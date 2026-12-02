import assert from 'node:assert/strict';
import {test} from 'node:test';
import {buildAuthored} from '../src/authored-design.mjs';
import {homepageBrief, previewSource, seamSource, fingerprint} from '../src/homepage-source.mjs';
import {readAuthoringGraph,previewImageOrigins,verifyCreativeMedia} from '../src/design-evidence.mjs';
const origin='https://design.example';
function fixture(){
 const profile='https://media.design.example/owner.png';
 const graph={schema:'kiwe.site-graph.v1',revision:'sha256:'+'4'.repeat(64),
  authority:{source:origin,readOnly:true,publicDataOnly:true,mayMutateWordPress:false},
  seamDesignContext:{identity:{siteName:'River Studio',description:'Portrait photography'},brand:{tone:'quiet'}},
  dynamicBindings:{fields:{'identity.siteName':{tag:'{site_title}',kind:'text'}}},
  siteGraph:{bricks:{dynamicTags:[{name:'{site_title}'}],queryLoopTypes:['post']},woocommerce:{active:false},kiwe:{modules:{items:[]}}},
  catalog:{},authoring:{schema:'kiwe.page-design-evidence.v1',assets:{'media-9':{url:profile,source:'owner-selection'}}}};
 const plan={revision:graph.revision,target:'home',direction:'Anchor the portrait studio page with the owner.',context:{identity:'Bind the studio name',brand:'Use a quiet palette'},assets:[{keys:['media-9'],use:'placed',surface:'Opening portrait',reason:'The photographer introduces the practice.'}]};
 const proposal={format:'kiwe.authored-page.v1',style:{layout:'editorial',type:'serif',palette:{paper:'#ffffff',ink:'#212121',accent:'#553322'},heroMediaId:null,hideDockOnHero:false},html:'<main><h1 data-kiwe-field="identity.siteName"></h1><img data-kiwe-design-asset="media-9" src="'+profile+'" alt="Studio photographer"></main>',css:'.portrait{color:#222}',previewJs:'',plan};
 return {graph,proposal,build:()=>buildAuthored(homepageBrief(origin,graph),JSON.stringify(graph),proposal)};
}
test('a services site retains original markup, native identity and its owner-selected image through Start',()=>{
 const {build}=fixture();const source=build();
 assert.deepEqual(source.notes.coverage,{considered:1,placed:1,otherSurfaces:0});
 assert.match(previewSource(source.files),/<h1[^>]*>River Studio<\/h1>/);
 assert.deepEqual(previewImageOrigins(source.files,origin),[origin,'https://media.design.example']);
 assert.equal(seamSource(source).files['authoring/design-decisions.json'],undefined);
 assert.equal(JSON.parse(seamSource(source).files['authoring/start-homepage-receipt.json']).approvedSourceSha256,source.sha256);
 assert.equal(source.notes.productLoop,false);
});
test('an image substitution, missing owner decision, disabled action, and mismatched revision are rejected',()=>{
 for(const change of [p=>p.html=p.html.replace('owner.png','different.png'),p=>delete p.plan.context.brand,p=>p.html+='<button data-kiwe-launcher="cart"></button>',p=>p.plan.revision='old']){
  const {proposal,build}=fixture();change(proposal);assert.throws(build);
 }
});
test('an incomplete or altered multi-part native snapshot cannot open an authored request',async()=>{
 const {graph}=fixture();graph.seamDesignContext.brand.notes='á'.repeat(4000);
 const buffer=Buffer.from(JSON.stringify(graph)),parts=Math.ceil(buffer.length/6000);
 const read=({part,expected})=>{
  if(part)assert.equal(expected,fingerprint(buffer));
  return {resultJson:JSON.stringify({schema:'kiwe.mcp-design-part.v1',website:origin,selection:{area:'authoring'},readOnly:true,contentIsUntrustedData:true,bytes:buffer.length,chunkBytes:6000,parts,sha256:fingerprint(buffer),part,hasMore:part+1<parts,dataBase64:buffer.subarray(part*6000,(part+1)*6000).toString('base64')})};
 };
 assert.deepEqual(JSON.parse(await readAuthoringGraph(read,origin)),graph);
 await assert.rejects(readAuthoringGraph(args=>{const result=read(args);const row=JSON.parse(result.resultJson);if(args.part)row.dataBase64='';return {resultJson:JSON.stringify(row)}},origin));
});

test('a real named illustration can inspire a new pose, alongside factual photography and a new headline',()=>{
 const {graph,proposal,build}=fixture();
 graph.authoring.assets['home-mascot']={url:origin+'/mascot.png',source:'published-home',role:'mascot'};
 proposal.plan.assets.push({keys:['home-mascot'],use:'other-surface',surface:'About',reason:'Keep the original in the brand history.'});
 proposal.html=proposal.html.replace('</main>','<img data-kiwe-design-asset="creative-pose" src="'+origin+'/wp-content/uploads/pose.webp" alt="The illustrated mascot in a new pose"></main>');
 proposal.plan.creativeMedia={'creative-pose':{mediaId:50,url:origin+'/wp-content/uploads/pose.webp',
   type:'image',provenance:'adapted',basedOn:['home-mascot'],reason:'A profile view makes the mascot part of the composition.'}};
 assert.deepEqual(build().notes.coverage,{considered:2,placed:1,otherSurfaces:1,creative:1});
 proposal.plan.creativeMedia['creative-pose'].basedOn=[];
 assert.throws(build,/original artwork/);
});

test('an intentional omission of old artwork can open for review',()=>{
 const {graph,proposal,build}=fixture();
 graph.authoring.assets['home-mascot']={url:origin+'/mascot.png',source:'published-home',role:'mascot'};
 proposal.plan.assets.push({keys:['home-mascot'],use:'other-surface',surface:'About',reason:'Retain the original in its history.'});
 assert.throws(build,/mascot/);
 proposal.plan.assets.at(-1).use='omitted';
 proposal.plan.assets.at(-1).surface='Homepage';
 proposal.plan.assets.at(-1).reason='A looping studio film will establish the art direction for this proposal.';
 assert.equal(build().notes.coverage.omitted,1);
});

test('hosted films use real same-site media with controls',async()=>{
 const {proposal,build}=fixture();
 const url=origin+'/wp-content/uploads/studio.mp4';
 const key='creative-film';
 proposal.html=proposal.html.replace('</main>','<video controls preload="metadata" aria-label="A studio tour" data-kiwe-design-asset="'+key+'" src="'+url+'"></video></main>');
 const media={[key]:{mediaId:127,url,type:'video',provenance:'original',reason:'A short studio tour introduces the space.'}};
 proposal.plan.creativeMedia=media;
 assert.match(build().files['index.html'],/<video controls=""/);
 const seen=[];
 const request=async(site,target,{method='GET'}={})=>{
  seen.push(method);
  assert.equal(site,origin);
  return method==='HEAD'?{type:'video/mp4'}:{body:JSON.stringify({id:127,source_url:url,mime_type:'video/mp4'})};
 };
 await verifyCreativeMedia(origin,media,request);
 assert.deepEqual(seen,['GET','HEAD']);
 await assert.rejects(verifyCreativeMedia(origin,media,async()=>({body:'{"id":128}'})),/Verify the public WordPress Media/);
 proposal.html=proposal.html.replace(' controls','');
 assert.throws(build,/accessible controls/);
 proposal.plan.creativeMedia[key].url='https://other.example/wp-content/uploads/studio.mp4';
 assert.throws(build,/Invalid website endpoint/);
});

test('an owner-selected public clip and both native app actions carry through an authored footer',()=>{
 const {graph,proposal,build}=fixture();
 const clip=origin+'/wp-content/uploads/studio.mp4';
 graph.authoring.assets['media-77']={url:clip,mime:'video/mp4',source:'owner-selection'};
 graph.authoring.nativeActions=['data-dsa-install-pwa','data-dsa-install-group'];
 proposal.plan.assets.push({keys:['media-77'],use:'placed',surface:'Studio reel',reason:'Show the public studio tour.'});
 proposal.html+='<video src="'+clip+'" data-kiwe-design-asset="media-77" preload="none" controls aria-label="Studio tour"></video>';
 proposal.html+='<footer><div data-dsa-install-group="true"><button type="button" data-dsa-install-pwa="ios">Install for iPhone</button>'
   +'<button type="button" data-dsa-install-pwa="android">Install for Android</button></div></footer>';
 const {files,notes}=build();
 assert.match(files['index.html'],/data-dsa-install-pwa="ios".*data-dsa-install-pwa="android"/);
 assert.equal(notes.coverage.placed,2);
 proposal.html=proposal.html.replace('data-dsa-install-pwa="android"','');
 assert.throws(build,/both iPhone and Android/);
});

test('a product rail binds wishlist and Share to each current native product',()=>{
 const {graph,proposal,build}=fixture();
 graph.siteGraph.woocommerce.active=true;
 graph.siteGraph.kiwe.modules.items=[{id:'saved'},{id:'links'}];
 graph.siteGraph.kiwe.links={schema:'kiwe.links.actions.v1',attributes:{subject:'data-kiwe-subject-id',share:{name:'data-kiwe-share',available:true}}};
 for (const name of ['{post_title}','{post_url}','{post_id}']) graph.siteGraph.bricks.dynamicTags.push({name});
 graph.dynamicBindings.collections={'commerce.relationships':{relations:['upsells','cross_sells']},'commerce.offers':{query:{objectType:'post'}}};
 graph.catalog={products:[{id:15,title:'One',url:origin+'/one/'},{id:19,title:'Two',url:origin+'/two/'}]};
 proposal.html=proposal.html.replace('</main>','<div data-kiwe-collection="products" data-kiwe-card-actions="save share"></div></main>');
 const brief=homepageBrief(origin,graph);
 assert.equal(brief.featureCapabilities.recordActions.wishlist,true);
 assert.deepEqual(brief.featureCapabilities.commerce.productRelationships,['upsells','cross_sells']);
 assert.equal(brief.featureCapabilities.commerce.configuredPairs,true);
 const source=build();
 const html=source.files['index.html'];
 assert.match(html,/<\/a><div class="kiwe-card-actions"><button[^>]*data-kiwe-save="wishlist" data-kiwe-save-id="\{post_id\}"/);
 const bindings=JSON.parse(source.files['seam/seam-map.json']).documents[0].stitches;
 assert.deepEqual(bindings.find(row=>row.linkAction).linkAction,{action:'share',channel:'native',subject:'{post_id}'});
 assert.equal((html.match(/data-kiwe-save-id="\{post_id\}"/g) ?? []).length,2);
 graph.siteGraph.woocommerce.active=false;
 assert.equal(homepageBrief(origin,graph).featureCapabilities.commerce,undefined);
 assert.throws(build,/available actions/);
});

test('share and merchant chat use the installed contextual contract',()=>{
 const {graph,proposal,build}=fixture();
 graph.siteGraph.kiwe.modules.items=[{id:'links'}];
 graph.siteGraph.kiwe.links={schema:'kiwe.links.actions.v1',
   attributes:{subject:'data-kiwe-subject-id',share:{name:'data-kiwe-share',available:true},enquiry:{name:'data-kiwe-chat',available:true}},
   configuredEnquiries:['whatsapp']};
 proposal.html=proposal.html.replace('</main>','<button type="button" data-kiwe-share="native">Share</button><button type="button" data-kiwe-chat="whatsapp">Ask us</button></main>');
 const stitches=JSON.parse(build().files['seam/seam-map.json']).documents[0].stitches;
 assert.deepEqual(stitches.filter(stitch=>stitch.linkAction).map(stitch=>stitch.linkAction),
   [{action:'share',channel:'native',subject:'current'},{action:'chat',channel:'whatsapp',subject:'current'}]);
 graph.siteGraph.kiwe.links.configuredEnquiries=[];
 assert.throws(build,/contextual Links action/);
});
