import assert from 'node:assert/strict';
import {test} from 'node:test';
import {buildAuthored} from '../src/authored-design.mjs';
import {homepageBrief, previewSource, seamSource, fingerprint} from '../src/homepage-source.mjs';
import {readAuthoringGraph,previewImageOrigins} from '../src/design-evidence.mjs';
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
