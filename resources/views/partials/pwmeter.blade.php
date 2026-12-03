<div class="progress my-2" style="height:6px"><div id="bar" class="progress-bar" style="width:0"></div></div>
<div id="hint" class="form-text mb-3">Start typing to check strength.</div>
<script>
(()=>{const pw=document.getElementById('pw'),bar=document.getElementById('bar'),hint=document.getElementById('hint');
pw.addEventListener('input',()=>{const p=pw.value,m=[];
 if(p.length<8)m.push('8+ characters');if(!/[A-Z]/.test(p))m.push('an uppercase letter');if(!/[a-z]/.test(p))m.push('a lowercase letter');
 if(!/\d/.test(p))m.push('a number');if(!/[^A-Za-z0-9]/.test(p))m.push('a symbol');
 const lvl=(p.length<8||m.length>=3)?'Weak':(m.length?'Medium':'Strong');
 bar.style.width=(100-m.length*20)+'%';bar.className='progress-bar '+(lvl=='Weak'?'bg-danger':lvl=='Medium'?'bg-warning':'bg-success');
 hint.textContent=lvl+(m.length?'. Add '+m.join(', ')+'.':'.');});})();
</script>
