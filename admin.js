jQuery(document).ready(function($){
const preview=$('#popup_images_preview');
function getImages(){
try{
const v=$('#popup_images').val();
const parsed=v?JSON.parse(v):[];
return Array.isArray(parsed)?parsed:[];
}catch(e){return [];}
}
function setImages(images){$('#popup_images').val(JSON.stringify(images));}
function renderThumb(id,url,link){
const thumb=$('<div class="popup-go-thumb" data-id="'+id+'" style="position:relative;width:150px;cursor:move;background:#fff;padding:4px;border:1px solid #dcdcde;border-radius:8px;"></div>');
const img=$('<img>').attr('src',url).css({'max-width':'100%','border-radius':'8px','display':'block','pointer-events':'none'});
const removeBtn=$('<button type="button" class="popup-go-remove-image" style="position:absolute;top:-8px;right:-8px;background:#ff4444;color:#fff;border:none;border-radius:50%;width:22px;height:22px;cursor:pointer;line-height:18px;">&times;</button>');
const linkInput=$('<input type="url" class="popup-go-image-link" placeholder="Link desta imagem (opcional)" style="width:100%;margin-top:6px;font-size:12px;box-sizing:border-box;">').val(link||'');
thumb.append(img).append(removeBtn).append(linkInput);
return thumb;
}
function reorderFromDom(){
const order=preview.find('.popup-go-thumb').map(function(){return String($(this).data('id'));}).get();
const images=getImages();
const reordered=order.map(function(id){
return images.find(function(img){return String(img.id)===id;});
}).filter(Boolean);
setImages(reordered);
}
if(preview.sortable){
preview.sortable({
items:'.popup-go-thumb',
cancel:'input, button',
tolerance:'pointer',
update:reorderFromDom
});
}
$(document).on('click','.popup-go-upload',function(e){
e.preventDefault();
const frame=wp.media({title:'Selecionar imagens do Pop-up',button:{text:'Usar estas imagens'},multiple:true});
frame.on('select',function(){
const selection=frame.state().get('selection').toJSON();
const images=getImages();
selection.forEach(function(a){
const exists=images.some(function(img){return String(img.id)===String(a.id);});
if(!exists){
images.push({id:a.id,link:''});
const thumbUrl=(a.sizes&&a.sizes.medium)?a.sizes.medium.url:a.url;
preview.append(renderThumb(a.id,thumbUrl,''));
}
});
setImages(images);
if(preview.sortable){preview.sortable('refresh');}
});
frame.open();
});
$(document).on('click','.popup-go-remove-image',function(){
const thumb=$(this).closest('.popup-go-thumb');
const id=String(thumb.data('id'));
setImages(getImages().filter(function(img){return String(img.id)!==id;}));
thumb.remove();
});
$(document).on('input','.popup-go-image-link',function(){
const thumb=$(this).closest('.popup-go-thumb');
const id=String(thumb.data('id'));
const link=$(this).val();
setImages(getImages().map(function(img){
if(String(img.id)===id) img.link=link;
return img;
}));
});
function togglePagesSelect(){const s=$('input[name="popup_display"]:checked').val();if(s==='specific')$('#popup_specific_pages').slideDown(200);else $('#popup_specific_pages').slideUp(200);}
$('input[name="popup_display"]').on('change',togglePagesSelect);togglePagesSelect();
});
