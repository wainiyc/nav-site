/* 前台：实时搜索过滤、快捷条状态、回到顶部 */
(function () {
    'use strict';

    var input = document.getElementById('siteSearch');
    var clearBtn = document.getElementById('searchClear');
    var quickbar = document.getElementById('quickbar');
    var sections = Array.prototype.slice.call(document.querySelectorAll('[data-section]'));
    var noResult = document.getElementById('noResult');
    var backTop = document.getElementById('backTop');
    var quickLinks = Array.prototype.slice.call(quickbar.querySelectorAll('.quick-link'));

    /* 搜索过滤：纯前端，隐藏无匹配的分类 */
    function applyFilter() {
        var query = input.value.trim().toLowerCase();
        var totalVisible = 0;

        sections.forEach(function (section) {
            var cards = Array.prototype.slice.call(section.querySelectorAll('.site-card'));
            var visible = 0;
            cards.forEach(function (card) {
                var haystack = (card.getAttribute('data-search') || '').toLowerCase();
                var matched = query === '' || haystack.indexOf(query) !== -1;
                card.hidden = !matched;
                if (matched) visible++;
            });
            var hideSection = query !== '' && visible === 0;
            section.hidden = hideSection;
            totalVisible += visible;

            var link = quickbar.querySelector('a[href="#' + section.id + '"]');
            if (link) link.hidden = hideSection;
        });

        noResult.hidden = !(query !== '' && totalVisible === 0);
        clearBtn.hidden = query === '';
        updateActiveLink();
    }

    input.addEventListener('input', applyFilter);
    clearBtn.addEventListener('click', function () {
        input.value = '';
        applyFilter();
        input.focus();
    });

    /* 快捷条高亮当前分类 */
    function stickyOffset() {
        var root = document.documentElement;
        var header = parseFloat(getComputedStyle(root).getPropertyValue('--header-h')) || 66;
        var bar = parseFloat(getComputedStyle(root).getPropertyValue('--bar-h')) || 44;
        return header + bar + 24;
    }

    function updateActiveLink() {
        var offset = stickyOffset();
        var activeId = '';
        sections.forEach(function (section) {
            if (section.hidden) return;
            if (section.getBoundingClientRect().top <= offset) activeId = section.id;
        });
        quickLinks.forEach(function (link) {
            var isActive = link.getAttribute('href') === '#' + activeId;
            link.classList.toggle('active', isActive);
        });
    }

    /* 回到顶部 */
    function updateBackTop() {
        backTop.hidden = window.pageYOffset < 300;
    }
    backTop.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    var scrollTimer = null;
    window.addEventListener('scroll', function () {
        updateBackTop();
        if (scrollTimer) return;
        scrollTimer = window.setTimeout(function () {
            updateActiveLink();
            scrollTimer = null;
        }, 80);
    }, { passive: true });

    window.addEventListener('resize', updateActiveLink);
    applyFilter();
    updateBackTop();
})();
