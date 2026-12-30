document.addEventListener('DOMContentLoaded',()=>{
  const btn=document.querySelector('.menu-btn'),links=document.querySelector('.nav-links');
  if(btn&&links)btn.addEventListener('click',()=>links.classList.toggle('open'));
  document.querySelectorAll('[data-confirm]').forEach(f=>f.addEventListener('submit',e=>{if(!confirm(f.dataset.confirm))e.preventDefault();}));
  // Driver earnings calculator
  const gross=document.getElementById('calc-gross');
  if(gross){
    const fmt=n=>'₦'+Math.round(n).toLocaleString('en-NG');
    const run=()=>{const g=+gross.value||0;
      document.getElementById('calc-gross-out').textContent=fmt(g);
      document.getElementById('calc-sasco').textContent=fmt(g*0.92);
      document.getElementById('calc-weekly').textContent=fmt(Math.max(g-9900,0));
      document.getElementById('calc-rival').textContent=fmt(g*0.80);
      document.getElementById('calc-save').textContent=fmt(g*0.12)+' more per week vs 20% commission';
    };
    gross.addEventListener('input',run);run();
  }
  // Rider fare calculator
  const corridor=document.getElementById('fare-corridor');
  if(corridor){
    const fmt=n=>'₦'+Math.round(n).toLocaleString('en-NG');
    const run=()=>{const solo=+corridor.selectedOptions[0].dataset.fare;
      const riders=+document.getElementById('fare-riders').value;
      const discount=riders>=3?0.40:riders===2?0.25:0;
      document.getElementById('fare-solo').textContent=fmt(solo);
      document.getElementById('fare-shared').textContent=fmt(solo*(1-discount));
      document.getElementById('fare-save').textContent=discount?('You save '+fmt(solo*discount)+' ('+(discount*100)+'% off)'):'Add a co-rider to unlock shared savings';
    };
    corridor.addEventListener('change',run);document.getElementById('fare-riders').addEventListener('change',run);run();
  }
});
