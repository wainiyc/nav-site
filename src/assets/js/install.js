/* 初始化向导交互：测试数据库 + 分步进度弹窗 */
(function () {
    'use strict';

    var welcomePanel = document.getElementById('welcomePanel');
    var configPanel = document.getElementById('configPanel');
    var form = document.getElementById('installForm');
    var testModal = document.getElementById('testModal');
    var progressModal = document.getElementById('progressModal');
    var doneModal = document.getElementById('doneModal');
    var stepList = document.getElementById('stepList');
    var progressHint = document.getElementById('progressHint');
    var progressActions = document.getElementById('progressActions');

    var STEPS = [
        { file: 'check_env.php',     label: '环境检查（PHP / PDO / 目录权限）' },
        { file: 'create_db.php',     label: '连接数据库（含自动建库）' },
        { file: 'create_tables.php', label: '创建数据表' },
        { file: 'seed_data.php',     label: '写入默认数据（示例 / 管理员）' },
        { file: 'write_config.php',  label: '生成 config/config.php' },
        { file: 'finish.php',        label: '写入 install.lock 完成初始化' }
    ];

    var running = false;
    var failedIndex = -1;

    function show(el) { el.hidden = false; }
    function hide(el) { el.hidden = true; }

    document.getElementById('btnStart').addEventListener('click', function () {
        hide(welcomePanel);
        show(configPanel);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    document.getElementById('btnBackWelcome').addEventListener('click', function () {
        hide(configPanel);
        show(welcomePanel);
    });

    Array.prototype.forEach.call(document.querySelectorAll('[data-close]'), function (btn) {
        btn.addEventListener('click', function () { hide(document.getElementById(btn.getAttribute('data-close'))); });
    });

    function formData() {
        var data = new FormData(form);
        data.delete('admin_pass2'); // 确认密码无需提交到后端
        return data;
    }

    function validateFields(keys) {
        for (var i = 0; i < keys.length; i++) {
            var key = keys[i];
            var el = form.elements[key];
            if (!el || el.value.trim() === '') {
                var label = form.querySelector('label[for="' + key + '"]');
                var name = label ? label.textContent.replace('*', '').trim() : key;
                alert('请填写：' + name);
                if (el) el.focus();
                return false;
            }
        }
        return true;
    }

    function validateDb() {
        return validateFields(['db_host', 'db_port', 'db_name', 'db_user']);
    }

    function validateBasic() {
        if (!validateFields(['site_name', 'db_host', 'db_port', 'db_name', 'db_user', 'prefix', 'admin_user', 'admin_pass'])) {
            return false;
        }
        var p1 = form.elements['admin_pass'].value;
        var p2 = form.elements['admin_pass2'].value;
        if (p1 !== p2) {
            alert('两次输入的管理员密码不一致');
            form.elements['admin_pass2'].focus();
            return false;
        }
        if (p1.length < 6) {
            alert('管理员密码长度至少 6 位');
            form.elements['admin_pass'].focus();
            return false;
        }
        return true;
    }

    async function request(file, data) {
        var response = await fetch('app/install/' + file, {
            method: 'POST',
            body: data,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!response.ok) {
            throw new Error('HTTP ' + response.status + '，请检查服务器配置');
        }
        return await response.json();
    }

    /* 测试数据库 */
    document.getElementById('btnTest').addEventListener('click', async function () {
        var btn = this;
        if (btn.disabled) return;
        if (!validateDb()) return;
        btn.disabled = true;
        btn.textContent = '测试中...';
        var box = document.getElementById('testResult');
        box.className = 'result-box';
        box.textContent = '正在连接数据库，请稍候...';
        show(testModal);
        try {
            var res = await request('test_db.php', formData());
            box.className = 'result-box ' + (res.ok ? 'ok' : 'err');
            box.innerHTML = (res.ok ? '✓ ' : '✕ ') + escapeHtml(res.msg || '') +
                (res.version ? '<small>' + escapeHtml(res.version) + '</small>' : '');
        } catch (err) {
            box.className = 'result-box err';
            box.textContent = '✕ 请求失败：' + err.message;
        } finally {
            btn.disabled = false;
            btn.textContent = '测试数据库';
        }
    });

    /* 开始初始化 */
    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (running || !validateBasic()) return;
        openProgress();
        await runFrom(0);
    });

    function openProgress() {
        failedIndex = -1;
        stepList.innerHTML = '';
        STEPS.forEach(function (step, index) {
            var li = document.createElement('li');
            li.id = 'step-' + index;
            li.innerHTML = '<span class="step-icon">' + (index + 1) + '</span><span>' + escapeHtml(step.label) + '</span>';
            stepList.appendChild(li);
        });
        progressHint.textContent = '请勿关闭页面，正在依次执行 ' + STEPS.length + ' 个步骤...';
        hide(progressActions);
        show(progressModal);
    }

    function setStep(index, state, message) {
        var li = document.getElementById('step-' + index);
        if (!li) return;
        li.className = state;
        var icon = li.querySelector('.step-icon');
        icon.textContent = state === 'ok' ? '✓' : (state === 'fail' ? '!' : (state === 'running' ? '…' : String(index + 1)));
        var msg = li.querySelector('.step-msg');
        if (!msg) {
            msg = document.createElement('small');
            msg.className = 'step-msg';
            li.appendChild(msg);
        }
        if (message) msg.textContent = message;
    }

    async function runFrom(startIndex) {
        running = true;
        failedIndex = -1;
        for (var i = startIndex; i < STEPS.length; i++) {
            setStep(i, 'running', '执行中...');
            progressHint.textContent = '正在执行：' + STEPS[i].label;
            try {
                var res = await request(STEPS[i].file, formData());
                if (res && res.ok) {
                    setStep(i, 'ok', res.msg || '完成');
                } else {
                    setStep(i, 'fail', (res && res.msg) ? res.msg : '未知错误');
                    failedIndex = i;
                    break;
                }
            } catch (err) {
                setStep(i, 'fail', '请求失败：' + err.message);
                failedIndex = i;
                break;
            }
        }
        running = false;
        if (failedIndex === -1) {
            progressHint.textContent = '全部步骤完成，即将跳转...';
            hide(progressModal);
            show(doneModal);
            setTimeout(function () { window.location.href = 'index.php'; }, 1400);
        } else {
            progressHint.textContent = '初始化未完成，可重试当前步骤或修改配置。';
            show(progressActions);
        }
    }

    document.getElementById('btnRetry').addEventListener('click', function () {
        if (running || failedIndex < 0) return;
        hide(progressActions);
        runFrom(failedIndex);
    });

    document.getElementById('btnBackConfig').addEventListener('click', function () {
        if (running) return;
        hide(progressModal);
        show(configPanel);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, function (ch) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch];
        });
    }
})();
