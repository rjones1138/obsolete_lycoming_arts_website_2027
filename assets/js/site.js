const menu=document.querySelector('.menu-toggle');if(menu)menu.addEventListener('click',()=>{const open=menu.getAttribute('aria-expanded')!=='true';menu.setAttribute('aria-expanded',String(open));document.getElementById('nav-links').classList.toggle('open',open)});document.querySelectorAll('[data-carousel]').forEach(section=>{const track=section.querySelector('.track');const move=dir=>{const slide=track.querySelector('.slide');if(!slide)return;track.scrollBy({left:dir*(slide.getBoundingClientRect().width+parseFloat(getComputedStyle(track).gap||0)),behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'})};section.querySelector('[data-prev]').addEventListener('click',()=>move(-1));section.querySelector('[data-next]').addEventListener('click',()=>move(1))});


const submenuButtons=[...document.querySelectorAll('.submenu-toggle')];
function setSubmenu(button,open){button.setAttribute('aria-expanded',String(open));document.getElementById(button.getAttribute('aria-controls')).hidden=!open;}
submenuButtons.forEach(button=>button.addEventListener('click',()=>{const open=button.getAttribute('aria-expanded')!=='true';submenuButtons.forEach(b=>setSubmenu(b,b===button&&open));}));
document.addEventListener('click',event=>submenuButtons.forEach(b=>{if(!b.closest('.nav-group').contains(event.target))setSubmenu(b,false);}));
document.addEventListener('keydown',event=>{if(event.key==='Escape')submenuButtons.forEach(b=>{if(b.getAttribute('aria-expanded')==='true'){setSubmenu(b,false);b.focus();}});});

// Show the gallery-hours announcement once per browser/site installation.
(() => {
  const notice = document.getElementById('visitor-notice');
  if (!notice || typeof notice.showModal !== 'function') return;
  // The script lives at <installation>/assets/js/site.js on every route.
  // Use the same installation key on root and nested pages.
  const script = document.currentScript;
  const mount = script && script.src ? new URL('../../', script.src).pathname : new URL('.', document.baseURI).pathname;
  const prefix = 'lycoming-arts:visitor-notice:v1:';
  const key = prefix + mount;
  function hasSeen(storage) {
    if (storage.getItem(key) === '1') return true;
    // Migrate a previous nested-route key, if present, without touching other installations.
    if (mount !== '/') {
      for (let i=0; i<storage.length; i++) {
        const old = storage.key(i);
        if (old && old.startsWith(key) && storage.getItem(old) === '1') {
          storage.setItem(key, '1'); return true;
        }
      }
    }
    return false;
  }
  let seen = false;
  try { seen = hasSeen(localStorage); } catch (_) {
    try { seen = hasSeen(sessionStorage); } catch (_) { return; }
  }
  if (seen) return;
  const previousFocus = document.activeElement;
  notice.addEventListener('close', () => { if (previousFocus instanceof HTMLElement) previousFocus.focus(); });
  notice.showModal();
  try { localStorage.setItem(key, '1'); } catch (_) {
    try { sessionStorage.setItem(key, '1'); } catch (_) {}
  }
})();

// Sponsor carousel: paginate whole groups, independently of other carousels.
document.querySelectorAll('[data-sponsor-gallery]').forEach(gallery => {
  const items = Array.from(gallery.querySelectorAll('.sponsor-item'));
  const dots = gallery.querySelector('.sponsor-dots');
  const arrows = gallery.querySelector('.sponsor-arrows');
  const status = gallery.querySelector('.sponsor-status');
  let page = 0, perPage = 0;
  const count = () => Number(getComputedStyle(gallery).getPropertyValue('--sponsors-per-page')) || 5;
  function render() {
    const pages = Math.ceil(items.length / perPage);
    items.forEach((item, index) => { item.hidden = index < page * perPage || index >= (page + 1) * perPage; });
    dots.replaceChildren();
    for (let i = 0; i < pages; i++) {
      const dot = document.createElement('button');
      dot.type = 'button';
      dot.setAttribute('aria-label', `Sponsor page ${i + 1} of ${pages}`);
      if (i === page) dot.setAttribute('aria-current', 'true');
      dot.addEventListener('click', () => { page = i; render(); dots.children[i]?.focus(); });
      dots.append(dot);
    }
    arrows.hidden = dots.hidden = pages <= 1;
    status.textContent = `Sponsor page ${page + 1} of ${pages}`;
  }
  function move(delta) { const pages = Math.ceil(items.length / perPage); page = (page + delta + pages) % pages; render(); }
  gallery.querySelector('[data-sponsor-prev]').addEventListener('click', () => move(-1));
  gallery.querySelector('[data-sponsor-next]').addEventListener('click', () => move(1));
  function resize() { const next = count(); if (next === perPage) return; page = Math.floor(page * perPage / next); perPage = next; render(); }
  resize(); window.addEventListener('resize', resize);
});

// Move the gallery support CTA below the partnership.
{ const band=document.querySelector('#main .neighborhood-help-band'); const beal=document.querySelector('#main .beal-partnership'); if(band && beal) beal.after(band); }
