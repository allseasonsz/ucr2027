"""Run only on an isolated empty local test installation."""
import requests,re
s=requests.Session()
s.trust_env=False
url='http://127.0.0.1:8133'
def get(path):
 global page
 page=s.get(url+path)
 assert page.ok,(path,page.status_code)
def token(name):
 return re.search('name="'+name+'" value="([^"]+)"',page.text)[1]
def post(path,**data):
 global page
 page=s.post(url+path,data=dict(data,_token=token('_token')))
 assert page.ok and ('class="notice"' not in page.text or 'Changes saved' in page.text),(path,page.status_code,page.text.split('class="notice"')[-1][:120])
get('/admin')
assert page.url.endswith('/login')
post('/login',email='test@example.org',password='local-only-demo-pass')
assert 'Booking desk' in page.text
for tab,data in [
 ('places',dict(name='Test Base')),
 ('trips',dict(name='Lake',pickup=1,dropoff=1,type='round_trip',active=1)),
 ('cars',dict(name='Test car',seats=5,units=1,active=1)),
 ('rates',dict(trip=1,car=1,starts='2035-01-01',ends='2035-12-31',season='Regular',daily=3200,active=1))]:
 get('/admin?tab='+tab)
 post('/admin/'+tab,**data)
 assert 'Changes saved' in page.text
get('/')
q=dict(trip=1,car=1,starts='2035-04-01',ends='2035-04-02',guests=2)
post('/quote',**q)
assert '6,400' in page.text
post('/reserve',customer='Test guest',phone='9999999999',email='guest@example.org',token=token('token'))
assert 'Pending' in page.text
receipt=page.url
get('/')
response=s.post(url+'/quote',data=dict(q,_token=token('_token')),headers={'Accept':'application/json'})
assert response.status_code==422 and 'unavailable' in response.text,response.text[:120]
for status in ('Confirmed','Cancelled'):
 get('/admin')
 post('/admin/bookings',id=1,status=status)
 assert status in s.get(receipt).text
get('/')
post('/quote',**q)
assert '6,400' in page.text
print('Portal flow passed')
