/* empty css                     */var e=window.matchMedia(`(prefers-reduced-motion: reduce)`).matches,t=(e,t=document)=>t.querySelector(e),n=(e,t=document)=>Array.from(t.querySelectorAll(e));function r(){let r=t(`.tk-so-stage`),a=t(`.tk-so-detail`);if(!r||!a)return;let o=window.HIMASIF_STRUKTUR_PERIODE;if(Array.isArray(o)&&o.length||(o=Array.isArray(window.HIMASIF_STRUKTUR)?[{id:`sekarang`,label:`Sekarang`,unit:window.HIMASIF_STRUKTUR}]:[]),o=o.filter(e=>Array.isArray(e.unit)&&e.unit.length),!o.length)return;let s=e=>String(e??``).replace(/[&<>"']/g,e=>({"&":`&amp;`,"<":`&lt;`,">":`&gt;`,'"':`&quot;`,"'":`&#39;`})[e]),c=e=>String(e||`?`).trim().split(/\s+/).slice(0,2).map(e=>e[0]).join(``).toUpperCase(),l=e=>{let t=String(e||``).trim().split(/\s+/);return`<b>${s(t[0]||``)}</b> ${s(t.slice(1).join(` `))}`},u=(e,t=``)=>`<div class="tk-so-avatar ${t}" data-initials="${s(c(e.nama))}"><span>${s(c(e.nama))}</span>`+(e.foto?`<img src="${s(e.foto)}" alt="${s(e.nama)}" loading="lazy">`:``)+`</div>`,d=(e,t)=>e&&e.length?`<ul class="tk-so-checks${t?` is-2col`:``}">`+e.map(e=>{let t=String(e).split(` `);return`<li><i class="fa-regular fa-circle-check" aria-hidden="true"></i><span><b>${s(t[0])}</b> ${s(t.slice(1).join(` `))}</span></li>`}).join(``)+`</ul>`:``,f=e=>(e.pemimpin||[]).length+(e.kelompok||[]).reduce((e,t)=>e+(t.anggota||[]).length,0),p=t(`.tk-so-dots`),m=t(`.tk-so-period`),h=t(`.tk-so-periode`),g=0,_=o[0].unit,v=_.length,y=[],b=[],x=-1;function S(){r.innerHTML=_.map((e,t)=>`
        <button type="button" class="tk-so-card" role="option" data-i="${t}" style="--tk-unit:${s(e.warna||`#5358DD`)}" aria-label="${s(e.nama)}">
            <div class="tk-so-card__bg">${e.foto?`<img src="${s(e.foto)}" alt="" loading="lazy">`:``}</div>
            ${e.foto?``:`<i class="fas ${s(e.icon||`fa-users`)} tk-so-card__icon" aria-hidden="true"></i>`}
            <div class="tk-so-card__shade"></div>
            <span class="tk-so-card__chip">${s(e.label)}</span>
            <span class="tk-so-card__count"><i class="fas fa-user-group" aria-hidden="true"></i>${f(e)}</span>
            <div class="tk-so-card__body"><h3>${s(e.nama)}</h3><p>${s(e.tagline)}</p></div>
        </button>`).join(``),p.innerHTML=_.map((e,t)=>`<button type="button" class="tk-so-dot" role="tab" data-i="${t}" aria-label="${s(e.nama)}"></button>`).join(``),y=n(`.tk-so-card`,r),b=n(`.tk-so-dot`,p),v=_.length,n(`.tk-so-card__bg img`,r).forEach(e=>e.addEventListener(`error`,()=>e.remove()))}function C(){if(!y.length)return;let e=y[0].offsetWidth,t=window.innerWidth<768?e*.62:e*.78;y.forEach((e,n)=>{let r=n-x;r>v/2&&(r-=v),r<-v/2&&(r+=v);let i=Math.abs(r),a=r*t,o=-i*160,s=-r*28,c=i===0?1:.84;e.style.transform=`translateX(${a}px) translateZ(${o}px) rotateY(${s}deg) scale(${c})`,e.style.opacity=i>2?0:i===2?.35:i===1?.75:1,e.style.zIndex=10-i,e.style.filter=i===0?`none`:`brightness(0.8)`,e.style.pointerEvents=i>1?`none`:``,e.classList.toggle(`is-active`,i===0),e.setAttribute(`aria-selected`,i===0?`true`:`false`),e.tabIndex=i===0?0:-1}),b.forEach((e,t)=>{e.classList.toggle(`is-active`,t===x),e.setAttribute(`aria-selected`,t===x?`true`:`false`)})}let w=t(`.tk-so-title`);function T(e){let r=0,c=()=>`style="--i:${r++}"`,f=``;if((e.pemimpin||[]).forEach((t,n)=>{f+=`
            <article class="tk-card tk-so-lead tk-so-in${n%2?` is-reverse`:``}" style="--tk-unit:${s(e.warna)};--i:${r++}" data-tk-tilt-soft>
                <div class="tk-so-lead__photo">
                    ${u(t)}
                    <div class="tk-so-tag"><strong>${l(t.nama)}</strong><span>${s(t.jabatan)}</span></div>
                </div>
                <div class="tk-so-lead__body">
                    <h3>${s(t.jabatan)}</h3>
                    <p>${s(t.deskripsi)}</p>
                    ${t.peran&&t.peran.length?`<h4>Peran ${s(t.jabatan)}, yaitu:</h4>`:``}
                    ${d(t.peran,!0)}
                </div>
            </article>`}),(e.kelompok||[]).forEach(t=>{f+=`
            <div class="tk-so-group">
                <span class="tk-so-group__label tk-so-in" ${c()}>${s(t.label)}</span>
                <h3 class="tk-so-in" ${c()}>${s(t.judul)}</h3>
                <div class="tk-so-members">
                    ${(t.anggota||[]).map(t=>`
                    <div class="tk-card tk-so-member tk-so-in" style="--tk-unit:${s(e.warna)};--i:${r++}">
                        ${u(t)}
                        <div class="tk-so-member__info"><h4>${l(t.nama)}</h4><p>${s(t.jabatan)}</p></div>
                    </div>`).join(``)}
                </div>
                ${t.deskripsi?`<p class="tk-so-group__desc tk-so-in" ${c()}>${s(t.deskripsi)}</p>`:``}
                ${t.peran&&t.peran.length?`<div class="tk-so-in" ${c()}><h4 class="tk-so-group__peran">Peran ${s(t.judul)}, yaitu:</h4>${d(t.peran)}</div>`:``}
            </div>`}),e.proker&&e.proker.length){let t=e.proker.length;f+=`
            <div class="tk-so-proker">
                <div class="tk-so-proker__head tk-so-in" ${c()}>
                    <span class="tk-so-group__label">Program Kerja</span>
                    <h3>${s(e.nama)}</h3>
                </div>
                <div class="tk-so-pk-grid">
                    ${e.proker.map((n,r)=>`
                    <article class="tk-card tk-so-pk tk-so-in" ${c()}>
                        <div class="tk-so-pk__top"><span class="tk-so-pk__num">PROGRAM KERJA ${r+1}/${t}</span><span class="tk-so-pk__chip">${s(e.label===`BPH`?`BPH`:e.nama.replace(/^Departemen\s+/i,`Dept. `))}</span></div>
                        <h4>${s(n.nama)}</h4>
                        <p class="tk-so-pk__pj">Penanggung Jawab: <b>${s(n.pj||`-`)}</b></p>
                        <p class="tk-so-pk__desc">${s(n.deskripsi)}</p>
                        <button type="button" class="tk-so-pk__more" aria-expanded="false">Lihat selengkapnya<i class="fas fa-chevron-down" aria-hidden="true"></i></button>
                    </article>`).join(``)}
                </div>
            </div>`}g>0&&(f=`
            <div class="tk-so-past tk-so-in" style="--i:0">
                <i class="fas fa-clock-rotate-left" aria-hidden="true"></i>
                <span>Kamu sedang melihat kepengurusan <b>periode ${s(o[g].label)}</b>.</span>
                <button type="button" class="tk-so-past__btn">Lihat periode terbaru</button>
            </div>`+f),a.innerHTML=f;let p=t(`.tk-so-past__btn`,a);p&&p.addEventListener(`click`,()=>A(0,{scroll:!0})),n(`.tk-so-avatar img`,a).forEach(e=>{e.addEventListener(`error`,()=>e.remove())}),n(`.tk-so-pk`,a).forEach(e=>{let n=t(`.tk-so-pk__desc`,e),r=t(`.tk-so-pk__more`,e);requestAnimationFrame(()=>{n.scrollHeight<=n.clientHeight+2&&(r.style.display=`none`)}),r.addEventListener(`click`,()=>{let t=e.classList.toggle(`is-open`);r.setAttribute(`aria-expanded`,t?`true`:`false`),r.firstChild.textContent=t?`Tutup`:`Lihat selengkapnya`})}),i(a)}function E(){if(!history.replaceState)return;let e=new URL(location.href);g>0?e.searchParams.set(`periode`,o[g].id):e.searchParams.delete(`periode`),e.hash=_[x]?_[x].id:``,history.replaceState(null,``,e.toString())}function D(t,n){w&&(w.textContent=t.nama),n||e?(T(t),a.classList.remove(`is-leaving`,`is-entering`),a.offsetWidth,a.classList.add(`is-entering`)):(a.classList.remove(`is-entering`),a.classList.add(`is-leaving`),setTimeout(()=>{T(t),a.classList.remove(`is-leaving`),a.offsetWidth,a.classList.add(`is-entering`)},320))}function O(e,t={}){if(e=(e%v+v)%v,e===x&&!t.force)return;let n=x===-1;x=e,C(),t.keepUrl||E(),D(_[e],n)}function k(){if(h&&(h.textContent=`Periode `+o[g].label),!m)return;if(o.length<2){m.hidden=!0;return}m.hidden=!1;let e=t(`.tk-so-period__value`,m);e&&(e.textContent=o[g].label);let n=t(`.tk-so-period__menu`,m);n.innerHTML=o.map((e,t)=>`
            <li role="option" aria-selected="${t===g}">
                <button type="button" data-p="${t}" class="${t===g?`is-active`:``}">
                    <span>Periode ${s(e.label)}</span>
                    ${t===0?`<em>Terbaru</em>`:``}
                </button>
            </li>`).join(``)}function A(n,i={}){if(n<0||n>=o.length)return;let a=_[x]?_[x].id:null;g=n,_=o[n].unit,S();let s=a?_.findIndex(e=>e.id===a):-1;x=-1,k(),r.classList.remove(`is-swapping`),r.offsetWidth,r.classList.add(`is-swapping`),O(s>=0?s:0,{force:!0,keepUrl:i.keepUrl}),i.scroll&&t(`.tk-so-hero`).scrollIntoView({behavior:e?`auto`:`smooth`})}if(m){let e=t(`.tk-so-period__btn`,m),n=()=>{m.classList.remove(`is-open`),e.setAttribute(`aria-expanded`,`false`)};e.addEventListener(`click`,()=>{let t=m.classList.toggle(`is-open`);e.setAttribute(`aria-expanded`,t?`true`:`false`)}),m.addEventListener(`click`,e=>{let t=e.target.closest(`[data-p]`);t&&(n(),L(),A(+t.dataset.p))}),document.addEventListener(`click`,e=>{m.contains(e.target)||n()}),document.addEventListener(`keydown`,e=>{e.key===`Escape`&&n()})}r.addEventListener(`click`,n=>{let r=n.target.closest(`.tk-so-card`);if(!r||N)return;let i=+r.dataset.i;i===x?t(`#kenali`).scrollIntoView({behavior:e?`auto`:`smooth`}):(O(i),L())}),p.addEventListener(`click`,e=>{let t=e.target.closest(`.tk-so-dot`);t&&(O(+t.dataset.i),L())}),t(`.tk-so-prev`).addEventListener(`click`,()=>{O(x-1),L()}),t(`.tk-so-next`).addEventListener(`click`,()=>{O(x+1),L()}),r.addEventListener(`keydown`,e=>{e.key===`ArrowLeft`&&(O(x-1),L(),y[x].focus()),e.key===`ArrowRight`&&(O(x+1),L(),y[x].focus())});let j=0,M=!1,N=!1;r.addEventListener(`pointerdown`,e=>{(e.pointerType!==`mouse`||e.button===0)&&(M=!0,N=!1,j=e.clientX)}),r.addEventListener(`pointermove`,e=>{M&&Math.abs(e.clientX-j)>8&&(N=!0)});let P=e=>{if(!M)return;M=!1;let t=e.clientX-j;N&&Math.abs(t)>40&&(O(x+(t<0?1:-1)),L()),setTimeout(()=>{N=!1},0)};r.addEventListener(`pointerup`,P),r.addEventListener(`pointercancel`,P),r.addEventListener(`pointerleave`,P);let F=null;function I(){e||F||(F=setInterval(()=>O(x+1,{keepUrl:!0}),6e3))}function L(){clearInterval(F),F=null,R=!0}let R=!1,z=t(`.tk-so-carousel`);z.addEventListener(`mouseenter`,()=>{clearInterval(F),F=null}),z.addEventListener(`mouseleave`,()=>{R||I()}),`IntersectionObserver`in window&&new IntersectionObserver(([e])=>{e.isIntersecting&&!R?I():(clearInterval(F),F=null)},{threshold:.4}).observe(z),window.addEventListener(`resize`,C);let B=new URLSearchParams(location.search),V=o.findIndex(e=>e.id===B.get(`periode`));g=V>=0?V:0,_=o[g].unit,S(),k();let H=_.findIndex(e=>`#`+e.id===location.hash);O(H>=0?H:0,{keepUrl:!0}),(H>=0||V>0)&&(R=!0),window.addEventListener(`hashchange`,()=>{let e=_.findIndex(e=>`#`+e.id===location.hash);e>=0&&(O(e,{keepUrl:!0}),L())})}function i(t){!e&&window.matchMedia(`(pointer: fine)`).matches&&n(`[data-tk-tilt-soft]`,t).forEach(e=>{e.addEventListener(`mousemove`,t=>{let n=e.getBoundingClientRect(),r=(t.clientX-n.left)/n.width-.5,i=(t.clientY-n.top)/n.height-.5;e.style.transform=`perspective(1000px) rotateX(${(-i*4).toFixed(2)}deg) rotateY(${(r*4).toFixed(2)}deg)`}),e.addEventListener(`mouseleave`,()=>{e.style.transform=``})})}function a(){n(`[data-tk-words]`).forEach(e=>{if(e.dataset.tkWordsDone)return;e.dataset.tkWordsDone=`1`;let t=0,n=document.createDocumentFragment();Array.from(e.childNodes).forEach(e=>{e.nodeType===Node.TEXT_NODE?e.textContent.split(/\s+/).filter(Boolean).forEach(e=>{let r=document.createElement(`span`);r.className=`tk-hero-word`,r.style.animationDelay=`${t++*120}ms`,r.textContent=e,n.append(r,` `)}):e.nodeType===Node.ELEMENT_NODE&&(e.classList.add(`tk-hero-word`),e.style.animationDelay=`${t++*120}ms`,n.append(e,` `))}),e.replaceChildren(n)})}function o(){a(),r()}o();