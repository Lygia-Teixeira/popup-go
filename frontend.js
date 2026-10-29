jQuery(document).ready(function($){
if(typeof popupGoItems==='undefined'||popupGoItems.length===0)return;
const overlay=$('#popup-go-overlay'),container=$('#popup-go-container');
let current=0;

function showPopup(i){
if(i>=popupGoItems.length)return;
container.empty();
const item=popupGoItems[i];
let slide=0;
const wrap=$('<div class="popup-go-slides"></div>');
item.images.forEach(function(im,idx){
const img=$('<img>').attr('src',im.src).addClass('popup-go-slide');
if(idx===0)img.addClass('active');
if(im.srcset){img.attr('srcset',im.srcset).attr('sizes','(max-width: 900px) 100vw, 900px');}
if(im.link){img.css('cursor','pointer');img.on('click',function(){window.open(im.link,'_blank');});}
wrap.append(img);
});
container.append(wrap);

function goToSlide(idx){
slide=idx;
wrap.find('.popup-go-slide').removeClass('active').eq(idx).addClass('active');
container.find('.popup-go-dot').removeClass('active').eq(idx).addClass('active');
}

if(item.images.length>1){
const prev=$('<button class="popup-go-nav popup-go-prev" aria-label="Imagem anterior">&#10094;</button>');
const next=$('<button class="popup-go-nav popup-go-next" aria-label="Próxima imagem">&#10095;</button>');
const dots=$('<div class="popup-go-dots"></div>');
item.images.forEach(function(_,idx){
const dot=$('<span class="popup-go-dot"></span>');
if(idx===0)dot.addClass('active');
dot.on('click',function(){goToSlide(idx);});
dots.append(dot);
});
prev.on('click',function(){goToSlide((slide-1+item.images.length)%item.images.length);});
next.on('click',function(){goToSlide((slide+1)%item.images.length);});
container.append(prev).append(next).append(dots);
}

const closeBtn=$('<button id="popup-go-close" aria-label="Fechar pop-up">&times;</button>');
container.append(closeBtn);
overlay.fadeIn(0).css('display','flex');
closeBtn.on('click',function(){overlay.fadeOut(0,function(){setTimeout(function(){current++;showPopup(current);},5000);});});
}
showPopup(current);
});
