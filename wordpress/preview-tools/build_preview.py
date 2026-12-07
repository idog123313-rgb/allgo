import re, os, shutil, urllib.request, urllib.parse, sys
BASE='http://localhost:8080'; OUT=sys.argv[1]
shutil.rmtree(OUT,ignore_errors=True); os.makedirs(OUT+'/a')
pages=[l.split() for l in open('pages.txt') if l.strip()]
name={}
for t,slug,path in pages:
    name[urllib.parse.unquote(path)]= 'index.html' if path=='/' else slug+'.html'
assets={}
def asset(url):
    u=urllib.parse.urljoin(BASE+'/',url.replace('&#038;','&'))
    if u in assets: return assets[u]
    fn=os.path.basename(urllib.parse.urlparse(u).path)
    data=urllib.request.urlopen(u).read()
    if fn.endswith('.css'):
        css=data.decode()
        def fix(m):
            r=m.group(1).strip('\'"')
            if r.startswith('data:'): return m.group(0)
            return 'url(%s)'%asset(urllib.parse.urljoin(u,r)).replace('a/','',1)
        css=re.sub(r'url\(([^)]+)\)',fix,css); data=css.encode()
    open(f'{OUT}/a/{fn}','wb').write(data); assets[u]='a/'+fn; return assets[u]
extra=open('preview-extra.html').read()
for t,slug,path in pages:
    h=urllib.request.urlopen(BASE+path).read().decode()
    h=re.sub(r'<script\b.*?</script>\s*','',h,flags=re.S)
    h=re.sub(r'<link[^>]+rel=["\']?(?:EditURI|alternate|https://api.w.org/|shortlink|canonical|dns-prefetch|preload)["\']?[^>]*>\s*','',h)
    h=re.sub(r'<meta name="generator"[^>]*>','',h)
    def link(m):
        attr,url=m.group(1),m.group(2)
        p=urllib.parse.urlparse(url.replace(BASE,''))
        if url.startswith(('http://','https://')) and not url.startswith(BASE): return m.group(0)
        if url.startswith(('#','mailto:','data:','a/')) or url.split('#')[0] in name.values(): return m.group(0)
        pth=urllib.parse.unquote(p.path)
        if pth in name: return f'{attr}="{name[pth]}{"#"+p.fragment if p.fragment else ""}"'
        if re.search(r'\.(css|js|jpe?g|png|webp|svg|woff2?)$',pth): return f'{attr}="{asset(url)}"'
        return f'{attr}="index.html"'
    h=re.sub(r'<link[^>]+rel=["\']?modulepreload[^>]*>\s*','',h)
    h=re.sub(r"\b(href|src)='([^']+)'",lambda m:link(m),h)
    h=re.sub(r'\b(href|src)="([^"]+)"',link,h)
    # inline url() inside <style>
    h=re.sub(r"url\(['\"]?(%s[^)'\"]+|/wp-[^)'\"]+)['\"]?\)"%re.escape(BASE),lambda m:'url(%s)'%asset(m.group(1)),h)
    h=re.sub(r'/\*# sourceURL=[^*]*\*/','',h)
    h=h.replace('</head>','<meta name="claude:search" content="תצוגה מקדימה של אתר הסופרת ליאור עוז: עמוד בית עם הספרים, בלוג ועמודי תוכן, לבדיקה בטלפון ובמחשב והוספת הערות. A preview of a Hebrew author website for review and comments.">\n</head>',1)
    h=h.replace('</body>',extra+'</body>')
    open(f'{OUT}/{name[urllib.parse.unquote(path)]}','w').write(h)
print(sorted(os.listdir(OUT)), len(assets))
