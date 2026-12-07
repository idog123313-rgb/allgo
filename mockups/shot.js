const {chromium,devices}=require('playwright');
(async()=>{const b=await chromium.launch();
const url='file://'+__dirname+'/home.html';
let p=await b.newPage({viewport:{width:1280,height:900},deviceScaleFactor:2});
await p.goto(url); await p.screenshot({path:__dirname+'/home-desktop.png',fullPage:true});
const ctx=await b.newContext({...devices['iPhone 13']});
p=await ctx.newPage(); await p.goto(url);
const H=await p.evaluate(()=>document.body.scrollHeight), vh=844; let i=1;
for(let y=0;y<H;y+=640,i++){await p.evaluate(y=>window.scrollTo(0,y),y);await p.waitForTimeout(100);
 await p.screenshot({path:__dirname+`/home-mobile-${i}.png`});}
await p.evaluate(()=>window.scrollTo(0,0)); await p.click('.burger'); await p.waitForTimeout(100);
await p.screenshot({path:__dirname+'/home-mobile-menu.png'});
await b.close()})()
