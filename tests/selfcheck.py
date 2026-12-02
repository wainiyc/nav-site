#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""nav-site 静态自检：六场景，无需 PHP 运行时。

用法：
  python tests/selfcheck.py                  运行六场景静态自检
  python tests/selfcheck.py --archive X.Y.Z  幂等归档当前版本（已存在快照则拒绝）

退出码：0 = 全部通过；1 = 存在失败。
"""
import hashlib
import os
import re
import sys
import zipfile

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SRC = os.path.join(ROOT, "src")
DOCS = os.path.join(ROOT, "docs")
RELEASE = os.path.join(ROOT, "releases", "v0.1.0")
ZIP = os.path.join(RELEASE, "nav-site-v0.1.0.zip")
VERSION = "0.1.0"
RUNTIME_FILES = {"config/config.php", "install.lock"}

results = []


def report(name, ok, detail=""):
    results.append((name, ok, detail))
    print("[%s] %s%s" % ("PASS" if ok else "FAIL", name, (" - " + detail) if detail else ""))


def rel(path):
    return os.path.relpath(path, ROOT).replace("\\", "/")


def scenario1():
    """场景1：PHP 文件结构完整性（标签闭合、花括号配对、关键入口存在）。"""
    php_files = []
    for dp, _, fn in os.walk(SRC):
        for f in fn:
            if f.endswith(".php"):
                php_files.append(os.path.join(dp, f))
    bad = []
    for p in php_files:
        s = open(p, encoding="utf-8", errors="ignore").read()
        if "<?php" not in s:
            bad.append(rel(p) + ": no php tag")
            continue
        # 仅校验 PHP 代码块内的花括号配对；模板中的 CSS/JS 花括号不参与
        code = ""
        for block in re.findall(r"<\?php(.*?)(?:\?>|$)", s, flags=re.S):
            code += re.sub(r"/\*.*?\*/|//[^\n]*|#.*|'(?:\\.|[^'\\])*'|\"(?:\\.|[^\"\\])*\"", "", block, flags=re.S)
        if code.count("{") != code.count("}"):
            bad.append(rel(p) + ": php brace mismatch")
    for entry in ["index.php", "install.php", "app/bootstrap.php", "app/helpers.php",
                  "app/db.php", "admin/login.php", "app/themes/classic.php"]:
        if not os.path.exists(os.path.join(SRC, entry)):
            bad.append("missing entry: " + entry)
    report("S1 PHP文件结构完整性", not bad,
           "checked=%d, issues=%d%s" % (len(php_files), len(bad), (" | " + "; ".join(bad[:5])) if bad else ""))


def scenario2():
    """场景2：路径引用可达性（asset()/url()/NAV_ROOT，排除运行时生成文件）。"""
    missing = []
    checked = 0
    for dp, _, fn in os.walk(SRC):
        for f in fn:
            if not f.endswith((".php", ".js", ".css")):
                continue
            p = os.path.join(dp, f)
            s = open(p, encoding="utf-8", errors="ignore").read()
            for m in re.findall(r"asset\(\s*['\"]([^'\"]+)['\"]", s):
                checked += 1
                target = os.path.join(SRC, "assets", m.lstrip("/"))
                if not os.path.exists(target):
                    missing.append(rel(p) + ": asset:" + m)
            for m in re.findall(r"url\(\s*['\"]([^'\"]+)['\"]", s):
                checked += 1
                t = m.lstrip("/")
                if t and not os.path.exists(os.path.join(SRC, t)):
                    missing.append(rel(p) + ": url:" + m)
            for m in re.findall(r"NAV_ROOT\s*\.\s*['\"]([^'\"]+)['\"]", s):
                t = m.lstrip("/")
                if t in RUNTIME_FILES:
                    continue
                checked += 1
                if not os.path.exists(os.path.join(SRC, t)):
                    missing.append(rel(p) + ": NAV_ROOT:" + m)
    report("S2 路径引用可达性", not missing,
           "checked=%d, missing=%d%s" % (checked, len(missing), (" | " + "; ".join(missing[:5])) if missing else ""))


def scenario3():
    """场景3：部署包完整性与源码一致性。"""
    if not os.path.exists(ZIP):
        report("S3 部署包与源码一致性", False, "zip missing")
        return
    try:
        with zipfile.ZipFile(ZIP) as z:
            names = [n for n in z.namelist() if not n.endswith("/")]
            bad = []
            disk = {}
            for dp, _, fn in os.walk(SRC):
                for f in fn:
                    p = os.path.join(dp, f)
                    disk[rel(p).replace("src/", "", 1)] = p
            for n in names:
                p = disk.get(n.replace("\\", "/"))
                if p is None:
                    bad.append("zip-only: " + n)
                    continue
                if hashlib.sha256(z.read(n)).hexdigest() != hashlib.sha256(open(p, "rb").read()).hexdigest():
                    bad.append("diff: " + n)
            for n in disk:
                if n not in names:
                    bad.append("disk-only: " + n)
            report("S3 部署包与源码一致性", not bad,
                   "entries=%d, src=%d, issues=%d%s" % (len(names), len(disk), len(bad), (" | " + "; ".join(bad[:5])) if bad else ""))
    except zipfile.BadZipFile as e:
        report("S3 部署包与源码一致性", False, "bad zip: " + str(e))


def scenario4():
    """场景4：敏感文件与明文口令排除。"""
    issues = []
    forbidden = [os.path.join(SRC, "config", "config.php"), os.path.join(SRC, "install.lock")]
    for p in forbidden:
        if os.path.exists(p):
            issues.append("forbidden file present: " + rel(p))
    gi = os.path.join(ROOT, ".gitignore")
    if not os.path.exists(gi):
        issues.append(".gitignore missing")
    else:
        g = open(gi, encoding="utf-8").read()
        for token in ["config/config.php", "install.lock", "*.zip"]:
            if token not in g:
                issues.append("gitignore missing: " + token)
    # 扫描疑似硬编码口令赋值（排除变量读取与表单字段名）
    pat = re.compile(r"(?:password|passwd|pwd)\s*=\s*['\"]([^'\"]{6,})['\"]", re.I)
    for dp, _, fn in os.walk(SRC):
        for f in fn:
            if not f.endswith(".php"):
                continue
            p = os.path.join(dp, f)
            s = open(p, encoding="utf-8", errors="ignore").read()
            for m in pat.findall(s):
                if m.lower() in ("localhost", "charset", "fetchall"):
                    continue
                issues.append("possible plaintext secret: " + rel(p))
    report("S4 敏感文件与明文口令排除", not issues,
           "issues=%d%s" % (len(issues), (" | " + "; ".join(issues[:5])) if issues else ""))


def scenario5():
    """场景5：版本号一致性。"""
    issues = []
    targets = {
        "README.md": VERSION,
        "CHANGELOG.md": VERSION,
        os.path.join("docs", "版本总览.md"): VERSION,
        os.path.join("docs", "AI_HANDOFF.md"): VERSION,
        os.path.join("docs", "开发文档.md"): VERSION,
        os.path.join("tests", "selfcheck.py"): VERSION,
    }
    for t, v in targets.items():
        p = os.path.join(ROOT, t)
        if not os.path.exists(p):
            issues.append("missing: " + t)
        elif v not in open(p, encoding="utf-8", errors="ignore").read():
            issues.append("version mismatch: " + t)
    if os.path.basename(RELEASE) != "v" + VERSION:
        issues.append("release dir mismatch")
    report("S5 版本号一致性", not issues,
           "version=%s, targets=%d, issues=%d%s" % (VERSION, len(targets), len(issues), (" | " + "; ".join(issues[:5])) if issues else ""))


def scenario6():
    """场景6：文档存在性与 AI_HANDOFF 关键章节完整性。"""
    required = ["README.md", "CHANGELOG.md", os.path.join("docs", "使用说明.md"),
                os.path.join("docs", "开发文档.md"), os.path.join("docs", "AI_HANDOFF.md"),
                os.path.join("docs", "版本总览.md")]
    issues = []
    for t in required:
        if not os.path.exists(os.path.join(ROOT, t)):
            issues.append("missing: " + t)
    h = os.path.join(DOCS, "AI_HANDOFF.md")
    if os.path.exists(h):
        s = open(h, encoding="utf-8", errors="ignore").read()
        for section in ["30 秒速览", "业务硬约束", "代码地图", "完整规则", "决策记录",
                        "已知坑", "常见任务 Recipe", "验收清单", "交接清单"]:
            if section not in s:
                issues.append("AI_HANDOFF missing section: " + section)
    if not os.path.exists(os.path.join(RELEASE, "SHA256SUMS.txt")):
        issues.append("SHA256SUMS.txt missing")
    if not os.path.exists(os.path.join(RELEASE, "功能说明.md")):
        issues.append("功能说明.md missing")
    report("S6 文档与归档完整性", not issues,
           "issues=%d%s" % (len(issues), (" | " + "; ".join(issues[:6])) if issues else ""))


def scenario_archive(version):
    """幂等归档：同版本快照已存在则拒绝覆盖。"""
    import shutil
    vdir = "v" + version
    target = os.path.join(ROOT, "releases", vdir)
    if os.path.exists(os.path.join(target, "source")) and os.listdir(os.path.join(target, "source")):
        report("S7 归档幂等性", False, "snapshot already exists: " + vdir + " (refuse overwrite)")
        return
    os.makedirs(os.path.join(target, "source"), exist_ok=True)
    os.makedirs(os.path.join(target, "docs"), exist_ok=True)
    for item in os.listdir(SRC):
        s = os.path.join(SRC, item)
        d = os.path.join(target, "source", item)
        if os.path.isdir(s):
            shutil.copytree(s, d, dirs_exist_ok=True)
        else:
            shutil.copy2(s, d)
    for f in ["使用说明.md", "开发文档.md", "AI_HANDOFF.md", "版本总览.md"]:
        shutil.copy2(os.path.join(DOCS, f), os.path.join(target, "docs", f))
    shutil.copy2(os.path.join(ROOT, "CHANGELOG.md"), os.path.join(target, "CHANGELOG.md"))
    with zipfile.ZipFile(os.path.join(target, "nav-site-" + version + ".zip"), "w", zipfile.ZIP_DEFLATED) as z:
        for dp, _, fn in os.walk(SRC):
            for f in fn:
                p = os.path.join(dp, f)
                z.write(p, rel(p).replace("src/", "", 1))
    lines = []
    for dp, dn, fn in os.walk(target):
        dn.sort(); fn.sort()
        for f in fn:
            if f == "SHA256SUMS.txt":
                continue
            p = os.path.join(dp, f)
            lines.append("%s  %s" % (hashlib.sha256(open(p, "rb").read()).hexdigest(),
                                     os.path.relpath(p, target).replace("\\", "/")))
    with open(os.path.join(target, "SHA256SUMS.txt"), "w", encoding="utf-8", newline="\n") as fh:
        fh.write("\n".join(lines) + "\n")
    report("S7 归档幂等性", True, "created %s, checksums=%d" % (vdir, len(lines)))


def main():
    if len(sys.argv) >= 3 and sys.argv[1] == "--archive":
        scenario_archive(sys.argv[2])
        return 0 if results and results[-1][1] else 1
    print("nav-site selfcheck v%s" % VERSION)
    print("ROOT=%s" % ROOT)
    for fn in (scenario1, scenario2, scenario3, scenario4, scenario5, scenario6):
        try:
            fn()
        except Exception as e:
            report(fn.__name__, False, "exception: %r" % e)
    passed = sum(1 for _, ok, _ in results if ok)
    print("\nRESULT: %d/%d PASS" % (passed, len(results)))
    print("NOTE: PHP 语法检查与 Web 启动验证待确认（本机无 PHP/MySQL）")
    return 0 if passed == len(results) else 1


if __name__ == "__main__":
    sys.exit(main())
