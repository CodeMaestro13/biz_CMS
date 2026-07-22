(function(){
    'use strict';
    const toc=document.getElementById('br-toc'),nav=document.getElementById('br-toc-nav');
    if(toc&&nav){
        const toggle=toc.querySelector('.br-toc-toggle'),links=[...nav.querySelectorAll('.br-toc-link')],headings=links.map(link=>document.getElementById(decodeURIComponent(link.hash.slice(1))));
        toggle.addEventListener('click',()=>{const open=toc.classList.toggle('is-open');toggle.setAttribute('aria-expanded',open?'true':'false')});
        links.forEach((link,index)=>link.addEventListener('click',event=>{const heading=headings[index];if(!heading)return;event.preventDefault();window.scrollTo({top:Math.max(0,heading.getBoundingClientRect().top+window.pageYOffset-105),behavior:'smooth'});history.replaceState&&history.replaceState(null,'',link.hash);if(window.innerWidth<992){toc.classList.remove('is-open');toggle.setAttribute('aria-expanded','false')}}));
        let active=-1,queued=false;function update(){const marker=window.pageYOffset+125;let next=0;headings.forEach((heading,index)=>{if(heading&&heading.getBoundingClientRect().top+window.pageYOffset<=marker)next=index});if(next!==active){active=next;links.forEach((link,index)=>link.classList.toggle('active',index===active));const current=links[active];if(current&&(current.offsetTop<nav.scrollTop||current.offsetTop+current.offsetHeight>nav.scrollTop+nav.clientHeight))nav.scrollTop=Math.max(0,current.offsetTop-nav.clientHeight/2)}queued=false}window.addEventListener('scroll',()=>{if(!queued){queued=true;requestAnimationFrame(update)}},{passive:true});update();
    }
    document.querySelectorAll('.br-faq-item button').forEach(button=>button.addEventListener('click',()=>{const item=button.closest('.br-faq-item'),open=item.classList.toggle('is-open');button.setAttribute('aria-expanded',open?'true':'false')}));
    const topLink=document.querySelector('.br-tool-button[href="#article-top"]');if(topLink)topLink.addEventListener('click',event=>{event.preventDefault();window.scrollTo({top:0,behavior:'smooth'})});
    document.querySelectorAll('.br-copy-link').forEach(button=>button.addEventListener('click',async()=>{try{await navigator.clipboard.writeText(button.dataset.url);button.setAttribute('aria-label','Link copied');button.classList.add('is-copied')}catch(error){window.prompt('Copy this link',button.dataset.url)}}));
})();
