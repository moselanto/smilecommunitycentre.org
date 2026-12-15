# Smile Community Centre proportion check (phones and tablets).
# Usage: python3 prop.py <width> <out.json> [extra.css]
# Needs headless Chromium via Playwright (see setup-sandbox.sh) and LD_LIBRARY_PATH from ~/prop-env.sh.
# Flags: tall_strip, heavy_crop, distorted, very_tall_img, squeezed_head, narrow_text, stacked_half_column, card_gap.
# Resumable: re-running with the same out.json skips URLs already checked.

import asyncio,json,sys,os
from playwright.async_api import async_playwright
W=int(sys.argv[1]); out=sys.argv[2]; css=open(sys.argv[3]).read() if len(sys.argv)>3 else ''
URLS=os.environ.get('PROP_URLS') or os.path.join(os.path.dirname(os.path.abspath(__file__)),'urls_all.txt')
if not os.path.exists(URLS): URLS='/home/user/urls_all.txt'
urls=[l.strip() for l in open(URLS) if l.strip()]
JS=r"""(vw)=>{
const chain=e=>{const a=[];let c=e;for(let i=0;i<5&&c&&c!==document.body;i++){const cl=[...c.classList].filter(x=>!/^(elementor-(element|widget|col|column|top|inner|section|container)|e-con|e-flex|e-child|e-parent|smile-reveal|is-)/.test(x)||/elementor-element-[0-9a-z]{7}/.test(x)).slice(0,3).join('.');a.push(c.tagName.toLowerCase()+(cl?'.'+cl:''));c=c.parentElement}return a.join(' < ')};
const vis=e=>{const r=e.getBoundingClientRect();const s=getComputedStyle(e);return r.width>0&&r.height>0&&s.visibility!='hidden'&&s.display!='none'&&s.opacity!='0'};
const o=[];
document.querySelectorAll('img').forEach(im=>{if(!vis(im))return;const r=im.getBoundingClientRect();if(r.width<40||r.height<40)return;const s=getComputedStyle(im);const nw=im.naturalWidth,nh=im.naturalHeight;const ra=r.height/r.width;const na=nh&&nw?nh/nw:0;
 if(r.height>2*r.width&&r.width<0.5*vw)o.push({t:'tall_strip',w:Math.round(r.width),h:Math.round(r.height),c:chain(im),y:Math.round(r.y+scrollY)});
 else if(na&&s.objectFit=='cover'&&(ra/na>2.2||na/ra>2.6))o.push({t:'heavy_crop',w:Math.round(r.width),h:Math.round(r.height),nat:nw+'x'+nh,c:chain(im),y:Math.round(r.y+scrollY)});
 if(na&&s.objectFit!='cover'&&s.objectFit!='contain'&&Math.abs(ra/na-1)>0.12)o.push({t:'distorted',w:Math.round(r.width),h:Math.round(r.height),nat:nw+'x'+nh,c:chain(im),y:Math.round(r.y+scrollY)});
 if(r.height>1.35*window.innerHeight)o.push({t:'very_tall_img',w:Math.round(r.width),h:Math.round(r.height),c:chain(im),y:Math.round(r.y+scrollY)});
});
document.querySelectorAll('[style*="background-image"], .elementor-background-overlay').forEach(()=>{});
document.querySelectorAll('h1,h2,h3,h4,[class*="__title"]').forEach(h=>{if(!vis(h))return;const r=h.getBoundingClientRect();const s=getComputedStyle(h);const lh=parseFloat(s.lineHeight)||parseFloat(s.fontSize)*1.2;const lines=Math.round(r.height/lh);if(r.width<0.55*vw&&lines>=4)o.push({t:'squeezed_head',w:Math.round(r.width),lines,fs:s.fontSize,txt:h.textContent.trim().slice(0,60),c:chain(h),y:Math.round(r.y+scrollY)})});
document.querySelectorAll('p,li').forEach(p=>{if(!vis(p))return;const r=p.getBoundingClientRect();const s=getComputedStyle(p);const lh=parseFloat(s.lineHeight)||parseFloat(s.fontSize)*1.4;const lines=Math.round(r.height/lh);if(r.width<Math.min(0.45*vw,260)&&r.width>20&&lines>=6&&p.textContent.trim().length>80)o.push({t:'narrow_text',w:Math.round(r.width),lines,txt:p.textContent.trim().slice(0,50),c:chain(p),y:Math.round(r.y+scrollY)})});

document.querySelectorAll('.elementor-container').forEach(ct=>{const cols=[...ct.children].filter(c=>c.classList.contains('elementor-column')&&vis(c));if(cols.length<2)return;const cr=ct.getBoundingClientRect();const rs=cols.map(c=>c.getBoundingClientRect());
 const stacked=rs.every(q=>Math.abs(q.left-rs[0].left)<4)&&rs.some((q,i)=>i>0&&q.top>=rs[i-1].bottom-4);
 if(stacked&&rs.some(q=>q.width<0.7*cr.width&&q.height>60))o.push({t:'stacked_half_column',w:Math.round(Math.min(...rs.map(q=>q.width))),cw:Math.round(cr.width),c:chain(ct.parentElement),y:Math.round(cr.y+scrollY)})});
document.querySelectorAll('body *').forEach(c=>{const cs=getComputedStyle(c);const rad=parseFloat(cs.borderTopLeftRadius)||0;if(rad<8)return;const r=c.getBoundingClientRect();if(r.height<150||r.height>1600||r.width>0.98*vw||r.width<120)return;if(!vis(c))return;
 const deco=(parseFloat(cs.borderTopWidth)>0&&cs.borderTopStyle!='none')||cs.boxShadow!='none'||(cs.backgroundColor!='rgba(0, 0, 0, 0)'&&cs.backgroundColor!='transparent');if(!deco)return;
 const leaves=[...c.querySelectorAll('img,svg,h1,h2,h3,h4,h5,h6,p,li,a,label,.elementor-button,button,input,textarea,select,time,iframe,video,blockquote')].filter(e=>vis(e)).map(e=>e.getBoundingClientRect()).filter(q=>q.height>2&&q.bottom>r.top&&q.top<r.bottom);
 if(leaves.length<2)return;leaves.sort((a,b)=>a.top-b.top);let bot=leaves[0].bottom,maxg=0;for(const q of leaves.slice(1)){if(q.top-bot>maxg)maxg=q.top-bot;bot=Math.max(bot,q.bottom)}
 const tail=r.bottom-parseFloat(cs.paddingBottom)-bot;const head=leaves[0].top-r.top-parseFloat(cs.paddingTop);
 if(maxg>100||tail>120)o.push({t:'card_gap',w:Math.round(r.width),h:Math.round(r.height),gap:Math.round(maxg),tail:Math.round(tail),c:chain(c),y:Math.round(r.y+scrollY)})});
return o}"""
async def main():
    res=json.load(open(out)) if os.path.exists(out) else {}
    async with async_playwright() as p:
        b=await p.chromium.launch(args=['--no-sandbox'])
        ctx=await b.new_context(viewport={'width':W,'height':(1100 if W>=700 else 800)},device_scale_factor=1,is_mobile=True,has_touch=True,user_agent=('Mozilla/5.0 (Linux; Android 14; SM-X710) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36' if W>=700 else 'Mozilla/5.0 (Linux; Android 14; SM-A546E) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Mobile Safari/537.36'))
        pg=await ctx.new_page()
        for u in urls:
            if u in res: continue
            try:
                await pg.goto(u,wait_until='domcontentloaded',timeout=40000)
                if css: await pg.add_style_tag(content=css)
                await pg.evaluate("document.querySelectorAll('.smile-reveal').forEach(e=>e.classList.add('is-visible','is-in'));document.querySelectorAll('img[loading=lazy]').forEach(i=>i.loading='eager')")
                await pg.evaluate("async()=>{for(let y=0;y<document.body.scrollHeight;y+=700){scrollTo(0,y);await new Promise(r=>setTimeout(r,60))}scrollTo(0,0)}")
                await pg.wait_for_timeout(1200)
                res[u]=await pg.evaluate(JS,W)
            except Exception as e:
                res[u]={'error':str(e)[:200]}
            json.dump(res,open(out,'w'))
        await b.close()
asyncio.run(main())
