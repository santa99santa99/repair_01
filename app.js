const form = document.getElementById('repairForm');
const tbody = document.querySelector('#repairList tbody');
const phoneFilter = document.getElementById('phoneFilter');
const loadBtn = document.getElementById('loadBtn');

form.addEventListener('submit', e=>{
  e.preventDefault();
  const data = new FormData(form);
  fetch('repair.php?action=add',{method:'POST',body:data})
    .then(r=>r.json())
    .then(res=>{
      alert(res.message);
      if(res.ok){ 
        phoneFilter.value = data.get('phone');
        loadRepairs();
        form.reset();
      }
    });
});

loadBtn.addEventListener('click', loadRepairs);

function loadRepairs(){
  const phone = phoneFilter.value.trim();
  if(!phone){
    alert('กรุณากรอกเบอร์โทรของคุณเพื่อดูรายการ');
    return;
  }
  fetch('repair.php?action=list&phone='+encodeURIComponent(phone))
    .then(r=>r.json())
    .then(data=>{
      tbody.innerHTML='';
      data.forEach(r=>{
        const tr=document.createElement('tr');
        let imgHTML = r.image ? `<br><img src="uploads/${r.image}" width="50">` : '';
        tr.innerHTML=`
<td>${r.id}</td>
<td>${r.device}</td>
<td>${r.problem}${imgHTML}</td>
<td>${r.requested_date}</td>
<td>${r.requested_time}</td>
<td>${r.delivery_method}</td>
<td>${r.price_offer}</td>
<td>${r.approved}</td>
<td>${r.status}</td>
<td>${r.price_offer>0 && r.approved=='ยังไม่อนุมัติ' ? `<button onclick="approve(${r.id})">อนุมัติราคาซ่อม</button>` : ''}</td>`;
        tbody.appendChild(tr);
      });
    });
}

function approve(id){
  if(confirm('คุณต้องการอนุมัติราคาซ่อมใช่หรือไม่?')){
    fetch('repair.php?action=approve',{method:'POST',body:new URLSearchParams({id:id})})
    .then(r=>r.json()).then(res=>{
      alert(res.message);
      loadRepairs();
    });
  }
}

// โหลดสถานะอัตโนมัติทุก 10 วินาที
setInterval(()=>{ if(phoneFilter.value.trim()) loadRepairs(); },10000);
