const {chromium,devices}=require('playwright');
(async()=>{const b=await chromium.launch();
for(const o of (process.argv[2]||'abc').split('')){
 const url='file://'+__dirname+`/option-${o}.html`;
 let p=await b.newPage({viewport:{width:1280,height:860},deviceScaleFactor:1.5});
 await p.goto(url); await p.evaluate(()=>document.fonts.ready);
 await p.screenshot({path:`${__dirname}/shots/${o}-desktop.png`,fullPage:true});
 const ctx=await b.newContext({...devices['iPhone 13'],deviceScaleFactor:2}); p=await ctx.newPage(); await p.goto(url); await p.evaluate(()=>document.fonts.ready);
 await p.screenshot({path:`/tmp/claude-0/s/579391438351/scratchpad/${o}-mobile-full.png`,fullPage:true});
 await ctx.close();
}
await b.close()})()
