from playwright.sync_api import sync_playwright
from pathlib import Path
import re,sqlite3,secrets,io
from PIL import Image
from urllib.parse import urlparse
from collections import Counter
import os
os.chdir(Path(__file__).resolve().parent.parent)
Path('evidence').mkdir(exist_ok=True)
base='http://127.0.0.1:18564'
password=re.search(r'Local test password: (\w+)',Path('checks/login.local').read_text())[1]
errors=[]; audit=Counter(); checks=[]
def record(label):
    checks.append(label)
    print(label,flush=True)
def openPage(w,h):
    page=browser.new_page(viewport={'width':w,'height':h},is_mobile=w<600,has_touch=w<=800)
    page.set_default_timeout(7000)
    page.on('pageerror',lambda err: errors.append(str(err)))
    page.route('**/*',lambda r: r.continue_() if r.request.url.startswith(base+'/') else r.abort())
    return page
def shot(label,capture=True):
    p.wait_for_load_state()
    p.evaluate("document.fonts.ready")
    width=p.viewport_size['width']
    assert p.evaluate("document.documentElement.scrollWidth <= innerWidth"),(label,p.url,'overflow')
    assert p.evaluate("document.fonts.check('700 16px Figtree')"),'font'
    assert p.locator('main').count()==1,(p.url,p.locator('body').inner_text()[:200])
    assert not p.locator('img').evaluate_all('imgs=>imgs.some(i=>i.complete&&!i.naturalWidth)'),(p.url,'missing image')
    if capture: p.screenshot(path='evidence/%s-%s.png'%(label,width),full_page=True)
    audit[label]+=1
def inp(name,text): p.locator('[name="'+name+'"]').first.fill(text)
def login(name,secret=password):
    p.goto(base+'/login.php')
    inp('username',name);inp('password',secret)
    p.locator('main button').click()
    assert p.locator('header .menu strong').text_content()==name,p.locator('body').inner_text()[:120]
def menu(label):
    p.locator('.menu summary').click()
    p.locator('.menu').get_by_text(label,exact=True).click()
def signout():
    menu('Sign out')
    assert p.url.endswith('/login.php')
def verifyDB(query,args=()):
    with sqlite3.connect('private/preview.sqlite') as db:
        return db.execute(query,args).fetchone()[0]
with sync_playwright() as pw:
    browser=pw.chromium.launch(executable_path=os.getenv('CHROMIUM'),args=['--disable-dev-shm-usage'])
    for w,h in [(350,726),(390,844),(768,1024),(1440,900),(320,680)]:
        p=openPage(w,h)
        p.goto(base+'/patients/practitioners.php')
        assert p.url.endswith('/login.php')
        shot('login')
        login('visitor')
        inp('search','Herbalist');p.locator('[aria-label=Search]').click()
        assert '1–4 of 12' in p.locator('main').inner_text(),p.locator('main').inner_text()
        shot('search')
        p.locator('a.row').first.click()
        assert p.locator('h1').inner_text()=='Neema Mti'
        shot('practitioner')
        assert 'Kinondoni' in p.locator('dl').inner_text()
        assert 'Contact on WhatsApp' in p.locator('main').inner_text()
        p.get_by_text('Contact on WhatsApp').click()
        assert p.locator('#preview-contact').is_visible()
        p.locator('.medicine').scroll_into_view_if_needed()
        p.locator('.medicine').click();shot('medicine')
        assert p.locator('h1').inner_text()=='Moringa leaves'
        p.locator('.brand').click()
        assert p.locator('h1').inner_text()=='Neema Mti'
        p.locator('.brand').click()
        assert p.locator('input[name=search]').input_value()=='Herbalist'
        p.get_by_text('Next',exact=True).click()
        assert '5–8 of 12' in p.locator('main').inner_text()
        p.locator('a.row').first.click()
        p.locator('.brand').click()
        assert '5–8 of 12' in p.locator('main').inner_text()
        p.get_by_text('Previous',exact=True).click()
        p.locator('[aria-label=Filters]').click()
        p.locator('select').first.select_option(label='Arusha')
        p.get_by_text('Apply filters').click()
        assert p.locator('.row').count()==2
        shot('filtered')
        p.get_by_text('Clear all').click()
        inp('search','No such practitioner');p.locator('[aria-label=Search]').click()
        shot('empty')
        p.get_by_text('Clear search and filters').click()
        p.locator('.tabs a').last.click()
        assert p.locator('a.medicine').count()==1
        p.locator('.medicine').first.click()
        p.get_by_text('Write a review',exact=True).last.click()
        shot('review')
        assert p.locator('select').input_value()=='m1'
        menu('Profile');shot('profile')
        p.locator('.menu summary').click();p.keyboard.press('Escape')
        assert not p.locator('.menu').evaluate('n=>n.open')
        menu('Change password');shot('password',False)
        menu('Overview');shot('overview')
        assert p.goto(base+'/admin/admin.php').status==403
        assert p.goto(base+'/patients/pr-profile.php?id=13').status==404
        assert p.goto(base+'/patients/medicines.php?id=2').status==404
        p.goto(base+'/patients/index.php');signout()
        login('practice');shot('practice')
        menu('My medicines');shot('own-medicines')
        menu('Add medicine');shot('add')
        menu('Profile');shot('practice-profile')
        menu('Practitioners');shot('other-practitioners',False)
        p.locator('a.row').first.click();shot('other-profile',False)
        assert p.locator('h1').inner_text()=='Hassan Maji'
        signout()
        login('reviewer');shot('admin')
        menu('Verification');shot('pending')
        p.locator('a.row').first.click();shot('verification')
        assert 'incomplete' in p.locator('main').inner_text()
        assert not p.locator('dl:visible').evaluate_all("items=>items.some(el=>!el.textContent.trim())")
        assert not p.locator('main button[value=verify]').count()
        menu('Medicines');shot('moderate')
        menu('Reviews');shot('reviews',False)
        signout();p.close();record(f'{w}x{h}: patient, practitioner, administrator, account navigation, search/filter/page, back state, medicine details, denied roles, hidden and unavailable items')
    assert not errors,errors
    print(audit)
    browser.close()
