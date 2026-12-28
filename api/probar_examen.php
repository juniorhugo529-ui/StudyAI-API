<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>StudyAI | Aprende a tu ritmo</title>
<style>
:root{--violet:#5145e5;--ink:#182033;--muted:#687086;--line:#e4e5ef;--bg:#f5f6fc;--green:#087a45;--red:#b42318}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:15px/1.5 system-ui,sans-serif}main{max-width:870px;margin:auto;padding:28px 20px 60px}header{display:flex;align-items:center;gap:12px;margin-bottom:27px}.logo{width:46px;height:46px;display:grid;place-items:center;background:var(--violet);color:white;border-radius:15px;font-size:26px;font-weight:800}h1,h2,h3,p{margin:0}h1{font-size:24px;letter-spacing:-.8px}small,.muted{color:var(--muted)}.hero{background:linear-gradient(125deg,#3730a3,#7850d9);color:white;border-radius:22px;padding:24px;margin-bottom:18px}.hero h2{font-size:25px;line-height:1.2;max-width:500px}.hero p{color:#eae5ff;margin-top:8px}.modes{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin:18px 0}.mode{background:white;color:var(--ink);border:1px solid var(--line);padding:16px;text-align:left;display:flex;flex-direction:column;gap:5px;border-radius:15px;cursor:pointer;font:inherit}.mode[aria-pressed=true]{border:2px solid var(--violet);background:#eeecff;padding:15px}.mode strong{font-size:15px}.mode span{font-size:12px;color:var(--muted)}.panel,.question{background:white;border:1px solid var(--line);border-radius:19px;padding:22px;margin:15px 0;box-shadow:0 5px 20px #253a6610}label{display:block;font-weight:650;margin:15px 0 7px}input,textarea,select{width:100%;font:inherit;border:1px solid #d5d8e6;border-radius:10px;padding:12px;background:#fafaff;color:var(--ink)}textarea{min-height:130px;resize:vertical}.fields{display:grid;grid-template-columns:1fr 1fr;gap:12px}button.primary{border:0;background:var(--violet);color:white;padding:14px 20px;border-radius:11px;font:inherit;font-weight:700;cursor:pointer;min-height:48px}button.primary:disabled{opacity:.55;cursor:wait}#submit{width:100%;margin-top:20px}.status{white-space:pre-wrap;overflow-wrap:anywhere;border-radius:12px;padding:15px;background:#eeecff;color:#3730a3;margin:12px 0}.error{background:#fee2e2;color:#991b1b}.success{background:#dcfce7;color:#166534}.option{display:flex;align-items:flex-start;gap:10px;width:100%;font:inherit;text-align:left;border:1px solid var(--line);border-radius:10px;background:#f8f9fc;color:var(--ink);padding:13px;margin:8px 0;cursor:pointer}.option.selected{border:2px solid var(--violet);padding:12px;background:#eeecff}.option.correct{background:#dcfce7;border-color:#86efac;color:#166534}.option.wrong{background:#fee2e2;border-color:#fca5a5;color:#991b1b}.option:disabled{cursor:default}.explanation{background:#f0efff;border-radius:10px;padding:14px;margin-top:14px;white-space:pre-wrap}.question h3{font-size:17px;margin-bottom:12px;overflow-wrap:anywhere}.question p,.option{overflow-wrap:anywhere}.score{font-size:38px;color:var(--violet);font-weight:800}.bar{height:7px;background:#e8e7fa;border-radius:30px;overflow:hidden;margin-top:10px}.bar span{display:block;background:var(--violet);height:100%;transition:width .2s}.nav{display:flex;gap:10px;align-items:center;justify-content:space-between;flex-wrap:wrap}.secondary{border:1px solid var(--line);background:white;color:var(--violet);padding:12px 16px;border-radius:10px;font:inherit;font-weight:650;cursor:pointer}.secondary:disabled{opacity:.4;cursor:default}.hint{font-size:12px;color:var(--muted);margin-top:6px}button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:3px solid #aba4ff;outline-offset:2px}[hidden]{display:none!important}@media(max-width:560px){main{padding:18px 14px 45px}.modes{grid-template-columns:1fr}.mode{padding:13px 16px}.mode[aria-pressed=true]{padding:12px 15px}.panel,.question{padding:18px}.hero{padding:20px}.hero h2{font-size:23px}}
</style>
</head>
<body>
<main>
<header><div class="logo">S</div><div><h1>StudyAI</h1><small>Tu asistente de estudio</small></div></header>
<section class="hero"><h2>Convierte tus materiales en oportunidades para aprender.</h2><p>Elige cómo quieres estudiar y utiliza tus propios apuntes.</p></section>
<section class="modes" aria-label="Modo de estudio">
<button type="button" class="mode" data-mode="examen" aria-pressed="true"><strong>Modo examen</strong><span>Responde y obtén tu nota.</span></button>
<button type="button" class="mode" data-mode="estudio" aria-pressed="false"><strong>Modo estudio</strong><span>Aprende con respuestas explicadas.</span></button>
<button type="button" class="mode" data-mode="resolver" aria-pressed="false"><strong>Resolver preguntas</strong><span>La IA responde tus preguntas.</span></button>
</section>
<section class="panel"><h2 id="formTitle">Generar examen</h2>
<form id="form" method="post" enctype="multipart/form-data">
<input type="hidden" name="modo" id="modo" value="examen">
<label for="token">Token privado de prueba</label><input id="token" name="token" type="password" autocomplete="off" required placeholder="Tu contraseña de StudyAI"><p class="hint">No es la clave API de Gemini.</p>
<label for="archivo">Material de estudio</label><input type="file" id="archivo" name="archivo" accept=".pdf,.docx,.jpg,.jpeg,.png,.webp,.txt"><p class="hint">PDF, Word DOCX, imágenes o TXT · Máximo 8 MB (sujeto al límite del alojamiento).</p>
<label for="texto" id="textLabel">O pega tus apuntes</label><textarea id="texto" name="texto" placeholder="Escribe o pega aquí el contenido..."></textarea>
<div class="fields" id="settings">
<div><label for="cantidad">Cantidad</label><select id="cantidad" name="cantidad"><option value="5">5 preguntas</option><option value="10">10 preguntas</option><option value="20">20 preguntas</option><option value="30">30 preguntas</option><option value="50">50 preguntas</option></select></div>
<div><label for="nivel">Dificultad</label><select name="nivel" id="nivel"><option>Básico</option><option selected>Intermedio</option><option>Avanzado</option></select></div></div>
<p class="hint" style="margin-top:15px">Al continuar, enviarás este material al servidor y a Gemini para analizarlo. No subas datos personales o confidenciales. Verifica las respuestas de la IA.</p>
<button class="primary" id="submit" type="submit">Generar examen con IA</button>
</form></section>
<div id="status" role="status" aria-live="polite"></div><section id="results" aria-label="Resultados"></section>
</main>
<script>
'use strict';
const $=id=>document.getElementById(id), form=$('form'), submit=$('submit'), results=$('results'), status=$('status');
let mode='examen', busy=false, questions=[], answers=[], current=0, completed=false;
const labels={examen:'Generar examen',estudio:'Generar preguntas de estudio',resolver:'Resolver preguntas'};
function el(tag,cls,text){const node=document.createElement(tag);if(cls)node.className=cls;if(text!==undefined)node.textContent=text;return node}
function msg(text,type=''){status.replaceChildren(el('div','status '+type,text))}
function btn(text,cls,action){const b=el('button',cls,text);b.type='button';b.addEventListener('click',action);return b}
function changeMode(next){if(busy)return;mode=next;$('modo').value=next;document.querySelectorAll('.mode').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.mode===next)));$('formTitle').textContent=labels[next];$('textLabel').textContent=next==='resolver'?'O pega las preguntas que quieres resolver':'O pega tus apuntes';$('settings').hidden=next==='resolver';submit.textContent=labels[next]+' con IA';status.replaceChildren();results.replaceChildren();questions=[];answers=[];current=0;completed=false}
document.querySelectorAll('.mode').forEach(b=>b.addEventListener('click',()=>changeMode(b.dataset.mode)));
function validQuestion(q){return q&&typeof q.pregunta==='string'&&Array.isArray(q.alternativas)&&q.alternativas.length===5&&q.alternativas.every(a=>typeof a==='string')&&Number.isInteger(q.correcta)&&q.correcta>=0&&q.correcta<5&&typeof q.explicacion==='string'}
form.addEventListener('submit',async e=>{
 e.preventDefault();if(busy)return;
 const file=$('archivo').files[0],text=$('texto').value.trim(),token=$('token').value.trim();
 if(!token){msg('Ingresa tu token privado.','error');return}
 if(!file&&!text){msg('Selecciona un archivo o pega el contenido.','error');return}
 if(file&&file.size>8*1024*1024){msg('El archivo supera los 8 MB.','error');return}
 if(location.protocol!=='https:'&&location.hostname!=='localhost'&&location.hostname!=='127.0.0.1'){msg('Abre la página mediante HTTPS antes de enviar el token.','error');return}
 busy=true;submit.disabled=true;document.querySelectorAll('.mode').forEach(b=>b.disabled=true);submit.textContent='Analizando material…';results.replaceChildren();msg('Gemini está analizando tu material. Espera un momento.');
 const abort=new AbortController(),timer=setTimeout(()=>abort.abort(),120000);
 try{
  const data=new FormData(form);data.set('token',token);data.set('texto',text);data.set('modo',mode);
  const res=await fetch('./generar_examen.php',{method:'POST',body:data,credentials:'same-origin',cache:'no-store',signal:abort.signal});
  let payload;try{payload=await res.json()}catch{throw new Error('El servidor no devolvió JSON válido (HTTP '+res.status+'). Revisa el archivo PHP o las restricciones del alojamiento.')}
  if(!res.ok||payload.estado!=='ok')throw new Error((payload.mensaje||'Error del servidor')+(payload.codigo?' (Gemini '+payload.codigo+')':''));
  if(mode==='resolver'){
   if(!Array.isArray(payload.respuestas)||!payload.respuestas.length)throw new Error('No se encontraron preguntas para resolver.');
   payload.respuestas.forEach((r,i)=>{const c=el('article','question');c.append(el('h3','', (i+1)+'. '+r.pregunta),el('p','','Respuesta: '+r.respuesta),el('div','explanation',r.explicacion));results.append(c)});
   msg(payload.respuestas.length+' preguntas resueltas.','success');
  }else{
   if(!Array.isArray(payload.preguntas)||!payload.preguntas.length||!payload.preguntas.every(validQuestion))throw new Error('No se recibieron preguntas válidas.');
   questions=payload.preguntas;answers=Array(questions.length).fill(null);current=0;completed=false;
   msg(questions.length+' preguntas generadas.','success');renderQuiz();
  }
  results.scrollIntoView({behavior:'smooth',block:'start'});
 }catch(err){msg(err.name==='AbortError'?'La solicitud tardó demasiado. Intenta con menos preguntas.':err.message,'error')}
 finally{clearTimeout(timer);busy=false;submit.disabled=false;document.querySelectorAll('.mode').forEach(b=>b.disabled=false);submit.textContent=labels[mode]+' con IA'}
});
function questionCard(q,i,reveal,interactive){
 const c=el('article','question');c.append(el('h3','',(i+1)+'. '+q.pregunta));
 q.alternativas.forEach((a,j)=>{
  const selected=answers[i]===j,cl='option'+(selected?' selected':'')+(reveal&&j===q.correcta?' correct':'')+(reveal&&selected&&j!==q.correcta?' wrong':'');
  const b=btn('ABCDE'[j]+'. '+a+(reveal&&j===q.correcta?' ✓':''),cl,()=>{answers[i]=j;renderQuiz()});b.disabled=!interactive;b.setAttribute('aria-pressed',String(selected));c.append(b);
 });
 if(reveal){const note=answers[i]===null?'Respuesta correcta: ':answers[i]===q.correcta?'¡Correcto! ':'Respuesta incorrecta. ';c.append(el('div','explanation',note+'Opción '+'ABCDE'[q.correcta]+'. '+q.explicacion))}
 return c;
}
function renderQuiz(){
 results.replaceChildren();if(!questions.length)return;
 const q=questions[current],count=answers.filter(a=>a!==null).length;
 const top=el('div','panel');top.append(el('strong','', 'Pregunta '+(current+1)+' de '+questions.length),el('p','muted',count+' respondidas'));
 const bar=el('div','bar'),fill=el('span');fill.style.width=(count/questions.length*100)+'%';bar.append(fill);top.append(bar);results.append(top);
 results.append(questionCard(q,current,mode==='estudio'&&answers[current]!==null,true&&!(mode==='estudio'&&answers[current]!==null)));
 const nav=el('div','nav'),prev=btn('Anterior','secondary',()=>{current--;renderQuiz()});prev.disabled=current===0;
 const next=btn('Siguiente','primary',()=>{current++;renderQuiz()});next.disabled=current>=questions.length-1;
 const finish=btn(mode==='estudio'?'Ver resumen':'Finalizar examen','secondary',()=>{if(answers.some(a=>a===null)){msg('Todavía faltan preguntas. Responde todas antes de finalizar.','error');return}completed=true;renderScore()});
 nav.append(prev,next,finish);results.append(nav);
}
function renderScore(){
 if(!completed)return;results.replaceChildren();const correct=questions.reduce((n,q,i)=>n+(answers[i]===q.correcta?1:0),0);
 const panel=el('div','panel');panel.append(el('h2','','Tu resultado'),el('div','score',(correct*20/questions.length).toFixed(1)+' / 20'),el('p','muted',correct+' correctas · '+(questions.length-correct)+' incorrectas'));
 panel.append(btn('Intentar de nuevo','secondary',()=>{answers=Array(questions.length).fill(null);current=0;completed=false;msg('Nuevo intento.','success');renderQuiz()}));
 results.append(panel);questions.forEach((q,i)=>results.append(questionCard(q,i,true,false)));msg('Examen finalizado. Revisa tus respuestas.','success');results.scrollIntoView({behavior:'smooth'});
}
</script>
</body></html>
