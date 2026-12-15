#!/usr/bin/env python3
"""Compare proportion-check results with the accepted baseline.
Usage: python3 compare.py prop-baseline.json prop_360.json prop_393.json
Prints JSON: {"checked": {...}, "errors": [...], "new": [...], "resolved": [...]}"""
import json,sys,re
def key(w,u,f): return f"{w}|{re.sub(r'^https?://[^/]+','',u)}|{f['t']}|{f['c']}"
base=json.load(open(sys.argv[1]))
accepted=set(base.get('accepted',[]))
new=[];errors=[];seen=set();checked={}
for path in sys.argv[2:]:
    w=re.search(r'(\d+)\.json$',path).group(1)
    d=json.load(open(path)); checked[w]=len(d)
    for u,v in d.items():
        if isinstance(v,dict): errors.append({'width':w,'url':u,'error':v.get('error','')[:200]}); continue
        for f in v:
            k=key(w,u,f); seen.add(k)
            if k not in accepted:
                new.append({'width':int(w),'page':re.sub(r'^https?://[^/]+','',u),'type':f['t'],'detail':{x:f[x] for x in f if x not in('t','c')},'element':f['c'][:160]})
resolved=sorted(k for k in accepted if k.split('|')[0] in checked and k not in seen)
print(json.dumps({'checked':checked,'errors':errors,'new':new,'resolved':resolved},indent=1))
