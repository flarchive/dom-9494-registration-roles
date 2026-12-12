(function(){
 const app=flarum.reg.get('core','admin/app');
 const Extend=flarum.reg.get('core','common/extenders');
 const prefix='nuovacaptur-roles.';
 module.exports={extend:[new Extend.Admin().setting(()=>function(){
  const value=this.setting(prefix+'allowed','');
  const selected=String(value()||'').split(',').filter(Boolean);
  return m('div.Form-group',[m('label',app.translator.trans('nuovacaptur-registration-roles.admin.allowed')),m('p',app.translator.trans('nuovacaptur-registration-roles.admin.help')),...app.store.all('groups').filter(g=>Number(g.id())>4).map(g=>m('label',{style:'display:block;margin:8px 0'},[m('input',{type:'checkbox',checked:selected.includes(String(g.id())),onchange:e=>{const id=String(g.id());value((e.target.checked?[...selected,id]:selected.filter(x=>x!==id)).join(','));}}),' ',g.nameSingular()]))]);
 }).setting(()=>({setting:prefix+'multiple',label:app.translator.trans('nuovacaptur-registration-roles.admin.multiple'),type:'boolean'})).setting(()=>({setting:prefix+'required',label:app.translator.trans('nuovacaptur-registration-roles.admin.required'),type:'boolean'}))]};
})();
