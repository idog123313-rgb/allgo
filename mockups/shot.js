const {chromium}=require('playwright');
(async()=>{const b=await chromium.launch();
for(const [n,w,h] of [['desktop',1280,900],['mobile',390,844]]){
const p=await b.newPage({viewport:{width:w,height:h},deviceScaleFactor:1});
await p.goto('file://'+__dirname+'/home.html');
await p.screenshot({path:__dirname+'/home-'+n+'.png',fullPage:true});}
await b.close()})()
