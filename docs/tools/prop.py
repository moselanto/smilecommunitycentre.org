
import asyncio,json,sys,os
from playwright.async_api import async_playwright
W=int(sys.argv[1]); out=sys.argv[2]; css=open(sys.argv[3]).read() if len(sys.argv)>3 else ''
urls=[l.strip() for l in open('/home/user/urls_all.txt') if l.strip()]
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
document.querySelectorAll('p,li').forEach(p=>{if(!vis(p))return;const r=p.getBoundingClientRect();const s=getComputedStyle(p);const lh=parseFloat(s.lineHeight)||parseFloat(s.fontSize)*1.4;const lines=Math.round(r.height/lh);if(r.width<0.45*vw&&r.width>20&&lines>=6&&p.textContent.trim().length>80)o.push({t:'narrow_text',w:Math.round(r.width),lines,txt:p.textContent.trim().slice(0,50),c:chain(p),y:Math.round(r.y+scrollY)})});
return o}"""
async def main():
    res=json.load(open(out)) if os.path.exists(out) else {}
    async with async_playwright() as p:
        b=await p.chromium.launch(args=['--no-sandbox'])
        ctx=await b.new_context(viewport={'width':W,'height':800},device_scale_factor=1,is_mobile=True,has_touch=True,user_agent='Mozilla/5.0 (Linux; Android 14; SM-A546E) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Mobile Safari/537.36')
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
