(function(){
 const app=flarum.reg.get('core','forum/app');
 const {extend}=flarum.reg.get('core','common/extend');
 const Button=flarum.reg.get('core','common/components/Button');
 function groups(){const ids=String(app.forum.attribute('ncRolesAllowed')||'').split(',');return app.store.all('groups').filter(g=>Number(g.id())>4&&ids.includes(String(g.id())));}
 function picker(ctx, options){return m('div.Form-group',[m('label.label',app.translator.trans('nuovacaptur-registration-roles.forum.roles')),m('div',options.map(g=>m('label',{style:'display:block;text-align:left;margin:8px 0'},[m('input',{type:app.forum.attribute('ncRolesMultiple')?'checkbox':'radio',name:'nc-motor',checked:ctx.ncRoles.includes(String(g.id())),disabled:ctx.loading,onchange:e=>{const id=String(g.id());ctx.ncRoles=app.forum.attribute('ncRolesMultiple')?(e.target.checked?[...ctx.ncRoles,id]:ctx.ncRoles.filter(x=>x!==id)):[id];}}),' ',g.nameSingular()]))),app.forum.attribute('ncRolesRequired')?app.translator.trans('nuovacaptur-registration-roles.forum.required'):app.translator.trans('nuovacaptur-registration-roles.forum.optional')]);}
 app.initializers.add('nuovacaptur-registration-roles',()=>{
  const signup='flarum/forum/components/SignUpModal';
  extend(signup,'oninit',function(){this.ncRoles=[];});
  extend(signup,'fields',function(items){const options=groups();if(options.length)items.add('ncRoles',picker(this,options),0);});
  extend(signup,'submitData',function(data){if(groups().length)data.ncRegistrationRoles=(this.ncRoles||[]).join(',');});
  const settings='flarum/forum/components/SettingsPage';
  extend(settings,'oninit',function(){const user=app.session.user;this.ncRoles=user?user.groups().map(g=>String(g.id())):[];this.ncRoles=this.ncRoles.filter(id=>groups().some(g=>String(g.id())===id));});
  extend(settings,'settingsItems',function(items){const options=groups();if(!options.length||!app.session.user)return;items.add('ncRoles',m('div',[picker(this,options),m(Button,{className:'Button Button--primary',loading:this.ncSaving,onclick:async()=>{this.ncSaving=true;try{await app.session.user.save({ncRegistrationRoles:this.ncRoles.join(',')});app.alerts.show({type:'success'},app.translator.trans('nuovacaptur-registration-roles.forum.saved'));}finally{this.ncSaving=false;m.redraw();}}},app.translator.trans('nuovacaptur-registration-roles.forum.save'))]),-50);});
 });
 if(typeof module!=='undefined')module.exports={};
})();
