"""Prueba real HTTP de seis CRUD. Usa solo registros temporales propios.
ED3_URL, ED3_USER y ED3_PASSWORD se reciben del entorno.
Ejecutar: python tests/http_crud.py (servidor y base de pruebas/demostración activos).
"""
import os, re, html, json, time, urllib.request, urllib.parse, urllib.error, http.cookiejar
BASE=os.environ.get('ED3_URL','http://127.0.0.1:8080').rstrip('/')
USER=os.environ.get('ED3_USER','poouser@localhost')
PASSWORD=os.environ['ED3_PASSWORD']
RESULTS=[]
class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self,*args): return None
class Client:
    def __init__(self):
        self.jar=http.cookiejar.CookieJar()
        self.http=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(self.jar),NoRedirect())
    def request(self,path,data=None):
        payload=None if data is None else urllib.parse.urlencode(data).encode()
        req=urllib.request.Request(BASE+path,data=payload)
        try: r=self.http.open(req,timeout=40)
        except urllib.error.HTTPError as ex: r=ex
        return r.status,r.read().decode('utf-8'),r.headers
    def token(self,path):
        status,body,_=self.request(path)
        assert status==200,(path,status,body[:300])
        m=re.search(r'name="csrf" value="([a-f0-9]+)"',body)
        assert m,('missing csrf',path)
        return m.group(1),body
    def login(self,user,password):
        token,_=self.token('/login')
        return self.request('/login',{'csrf':token,'email':user,'password':password})
def check(name,condition):
    if not condition: raise AssertionError(name)
    RESULTS.append({'test':name,'result':'PASS'})
def record_id(body,slug,marker):
    for row in re.findall(r'<tr>(.*?)</tr>',body,re.S):
        if html.escape(marker,quote=True) in row:
            m=re.search('/'+slug+r'/edit\?id=(\d+)',row)
            if m:return int(m.group(1))
    raise AssertionError(('Record missing',slug,marker))
def run():
    anon=Client()
    check('Portada pública',anon.request('/')[0]==200)
    check('Temporadas públicas',anon.request('/temporadas/main')[0]==200)
    for slug in ['usuarios','resenas','personajes','episodios','miraculous']:
        check(slug+' protegido GET',anon.request('/'+slug+'/main')[0]==303)
        check(slug+' protegido POST',anon.request('/'+slug+'/delete',{'id':'1'})[0]==303)
    check('Escritura de temporadas protegida',anon.request('/temporadas/new')[0]==303)
    c=Client()
    check('Credenciales incorrectas',c.login(USER,'incorrecta')[0]==401)
    status,_,headers=c.login(USER,PASSWORD)
    check('Login válido',status==303)
    check('Cookie HttpOnly y SameSite', 'HttpOnly' in str(headers) and 'SameSite=Lax' in str(headers))
    check('CSRF ausente rechazado',c.request('/personajes/new',{'name':'No debe guardarse'})[0]==403)
    check('CSRF incorrecto rechazado',c.request('/personajes/delete',{'csrf':'invalid','id':'1'})[0]==403)
    check('Eliminar por GET rechazado',c.request('/personajes/delete?id=1')[0]==405)
    stamp='U4TEST-'+str(int(time.time()))
    created=[]
    try:
        fixtures=[('temporadas',{'name':stamp,'year':'2026','description':'Prueba temporal'}),
          ('personajes',{'name':stamp,'alias':'Heroe de prueba','description':'<script>alert(1)</script>'}),
          ('miraculous',{'name':stamp,'kwami':'Prueba','power':'Validación','description':'Temporal'}),
          ('usuarios',{'name':stamp,'phone':'5551234567','email':stamp.lower()+'@example.test','password':'U4-Test-Seguro-2026!'})]
        for slug,data in fixtures:
            token,_=c.token('/'+slug+'/new')
            check(slug+' crear',c.request('/'+slug+'/new',dict(data,csrf=token,id=0))[0]==303)
            _,body,_=c.request('/'+slug+'/main'); rid=record_id(body,slug,stamp); created.append((slug,rid))
            check(slug+' leer',rid>0)
            if slug=='temporadas': sid=rid
            if slug=='personajes': check('Salida HTML escapada','&lt;script&gt;' in body and '<script>alert(1)</script>' not in body)
            token,body=c.token('/'+slug+'/edit?id='+str(rid))
            check(slug+' formulario editar',stamp in body)
            updated=dict(data,name=stamp+' editado',csrf=token,id=rid)
            if slug=='usuarios': updated['password']=''
            check(slug+' actualizar',c.request('/'+slug+'/edit',updated)[0]==303)
            check(slug+' actualización persistida',stamp+' editado' in c.request('/'+slug+'/main')[1])
            if slug=='usuarios':
                other=Client(); check('Usuario nuevo puede iniciar sesión con hash',other.login(data['email'],data['password'])[0]==303)
                check('Cambiar nombre conservó contraseña',other.request('/usuarios/main')[0]==200)
                token,_=other.token('/usuarios/main')
                check('No eliminar usuario propio',other.request('/usuarios/delete',{'csrf':token,'id':rid})[0]==422)
                token,_=c.token('/usuarios/new')
                check('Correo duplicado rechazado',c.request('/usuarios/new',dict(data,csrf=token,id=0))[0]==422)
        for slug,data in [('resenas',{'season_id':sid,'author':stamp,'rating':'5','comment':'Reseña de prueba'}),('episodios',{'season_id':sid,'name':stamp,'episode_number':'1','synopsis':'Episodio temporal'})]:
            token,_=c.token('/'+slug+'/new')
            check(slug+' crear',c.request('/'+slug+'/new',dict(data,csrf=token,id=0))[0]==303)
            rid=record_id(c.request('/'+slug+'/main')[1],slug,stamp); created.append((slug,rid)); check(slug+' leer',rid>0)
            token,_=c.token('/'+slug+'/edit?id='+str(rid))
            updated=dict(data,csrf=token,id=rid)
            updated['comment' if slug=='resenas' else 'synopsis']=stamp+' editado'
            check(slug+' actualizar',c.request('/'+slug+'/edit',updated)[0]==303)
            check(slug+' actualización persistida',stamp+' editado' in c.request('/'+slug+'/main')[1])
        token,_=c.token('/resenas/new')
        check('Calificación inválida rechazada',c.request('/resenas/new',{'csrf':token,'season_id':sid,'author':stamp,'rating':'9','comment':'Inválida'})[0]==422)
        token,_=c.token('/episodios/new')
        check('Referencia inválida rechazada',c.request('/episodios/new',{'csrf':token,'season_id':'99999999','name':stamp,'episode_number':'2','synopsis':'Inválida'})[0]==422)
        check('Registro inexistente devuelve 404',c.request('/personajes/edit?id=99999999')[0]==404)
        for path in ['/config/database.local.php','/.git/config','/database/miraculous_db.sql','/logs/app.log']:
            check('Archivo privado no expuesto '+path,c.request(path)[0] in (403,404))
    finally:
        for slug,rid in reversed(created):
            token,_=c.token('/'+slug+'/main')
            check(slug+' eliminar',c.request('/'+slug+'/delete',{'csrf':token,'id':rid})[0]==303)
            check(slug+' eliminación persistida',c.request('/'+slug+'/edit?id='+str(rid))[0]==404)
    token,_=c.token('/usuarios/main')
    check('Logout POST',c.request('/logout',{'csrf':token})[0]==303)
    check('Sesión invalidada',c.request('/usuarios/main')[0]==303)
    print(json.dumps({'passed':len(RESULTS),'checks':RESULTS},ensure_ascii=False,indent=2))
if __name__=='__main__': run()
