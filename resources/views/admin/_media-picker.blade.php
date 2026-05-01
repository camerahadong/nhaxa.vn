{{-- Reusable Media Picker Modal - include once per page --}}
@once
<div id="mpModal" style="display:none" class="fixed inset-0 z-[9999] bg-black/70 flex items-stretch justify-center" onclick="mpClose()">
    <div class="bg-white dark:bg-[#212738] w-full max-w-[1000px] m-5 rounded flex flex-col shadow-2xl" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between px-4 h-12 bg-[#23282d] rounded-t flex-shrink-0">
            <h3 class="text-white font-semibold text-sm">Chọn ảnh từ Media Library</h3>
            <div class="flex items-center gap-3">
                <button type="button" onclick="mpUpload()" class="px-3 py-1 bg-[#0073aa] text-white text-xs font-medium rounded hover:bg-[#006799]">Upload mới</button>
                <button type="button" onclick="mpClose()" class="text-white/60 hover:text-white text-xl leading-none">&times;</button>
            </div>
        </div>
        <div id="mpGrid" class="flex-1 overflow-y-auto p-4 grid grid-cols-3 sm:grid-cols-5 md:grid-cols-6 gap-2 bg-[#f1f1f1] dark:bg-[#1a1f2e]" style="align-content:start"></div>
        <div class="flex items-center justify-end gap-3 px-4 py-3 bg-[#fcfcfc] dark:bg-[#212738] border-t border-gray-200 dark:border-gray-700 rounded-b flex-shrink-0">
            <button type="button" onclick="mpClose()" class="px-4 py-1.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-medium rounded border border-gray-300 dark:border-gray-600">Huỷ</button>
            <button type="button" id="mpInsert" onclick="mpConfirm()" disabled class="px-4 py-1.5 bg-[#0073aa] text-white text-xs font-medium rounded hover:bg-[#006799] disabled:bg-gray-400 disabled:cursor-not-allowed">Chọn ảnh này</button>
        </div>
    </div>
</div>
<style>
.mpi{aspect-ratio:1;border:3px solid transparent;border-radius:3px;overflow:hidden;cursor:pointer;background:#fff;position:relative}
.mpi img{width:100%;height:100%;object-fit:cover;display:block}
.mpi:hover{border-color:#94a3b8}
.mpi.on{border-color:#0073aa}
.mpi .mpc{position:absolute;bottom:3px;right:3px;width:20px;height:20px;background:#0073aa;border-radius:50%;display:none;align-items:center;justify-content:center}
.mpi.on .mpc{display:flex}
</style>
<script>
var _mpCb=null,_mpUrl=null,_mpPath=null;
function mpOpen(callback){_mpCb=callback;_mpUrl=null;_mpPath=null;document.getElementById('mpInsert').disabled=true;document.getElementById('mpModal').style.display='flex';mpLoad()}
function mpClose(){document.getElementById('mpModal').style.display='none'}
function mpConfirm(){if(_mpCb&&_mpPath){_mpCb(_mpUrl,_mpPath);mpClose()}}
function mpPick(el,url,path){document.querySelectorAll('.mpi.on').forEach(function(e){e.classList.remove('on')});el.classList.add('on');_mpUrl=url;_mpPath=path;document.getElementById('mpInsert').disabled=false}
function mpLoad(){
    var g=document.getElementById('mpGrid');g.innerHTML='<p class="col-span-full text-center text-gray-400 py-10">Đang tải...</p>';
    fetch('/quan-tri/media?type=image',{headers:{'Accept':'application/json'}})
    .then(function(r){return r.json()}).then(function(res){
        var d=res.data||[];if(!d.length){g.innerHTML='<p class="col-span-full text-center text-gray-400 py-10">Chưa có ảnh. Bấm Upload mới.</p>';return}
        var h='';d.forEach(function(i){
            var p=i.url.replace(/^https?:\/\/[^\/]+\//,'');
            h+='<div class="mpi" onclick="mpPick(this,\''+i.url+'\',\''+p+'\')"><img src="'+(i.thumb||i.url)+'" loading="lazy"><div class="mpc"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg></div></div>';
        });g.innerHTML=h;
    });
}
function mpUpload(){
    var inp=document.createElement('input');inp.type='file';inp.accept='image/*';inp.multiple=true;inp.click();
    inp.onchange=function(){if(!inp.files.length)return;var fd=new FormData();for(var i=0;i<inp.files.length;i++)fd.append('files[]',inp.files[i]);
        fetch('/quan-tri/media/upload',{method:'POST',body:fd,headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content||'{{ csrf_token() }}'}})
        .then(function(r){return r.json()}).then(function(d){if(d.success)mpLoad()});
    };
}
</script>
@endonce
