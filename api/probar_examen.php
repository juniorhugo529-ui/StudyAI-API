<?php
define('STUDYAI_API', true);
require_once __DIR__ . '/config.php';
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'none'; script-src 'unsafe-inline'; style-src 'unsafe-inline'; connect-src 'self'; img-src 'self' data:; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
studyai_session();
function esc($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if (!studyai_csrf_ok($_POST['csrf'] ?? '')) {
        http_response_code(403);
        $error = 'La sesión caducó. Recarga la página e inténtalo de nuevo.';
    } elseif ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        setcookie(session_name(), '', ['expires'=>time()-3600,'path'=>'/api/','secure'=>true,'httponly'=>true,'samesite'=>'Strict']);
        header('Location: ./probar_examen.php', true, 303);
        exit;
    } elseif ($action === 'login' && !studyai_authenticated()) {
        $user = $_POST['usuario'] ?? '';
        $password = $_POST['password'] ?? '';
        $secret = studyai_token();
        if (strlen($secret) < 24) {
            $error = 'El administrador debe configurar la contraseña del servidor.';
        } elseif (($_SESSION['next_attempt'] ?? 0) > time()) {
            $error = 'Espera unos segundos antes de volver a intentarlo.';
        } elseif (is_string($user) && is_string($password)
            && hash_equals(studyai_user(), trim($user))
            && hash_equals($secret, trim($password))) {
            session_regenerate_id(true);
            $_SESSION = [
                'studyai_auth' => hash_hmac('sha256', studyai_user(), $secret),
                'studyai_expiry' => time() + 28800
            ];
            studyai_csrf();
            header('Location: ./probar_examen.php', true, 303);
            exit;
        } else {
            $_SESSION['attempts'] = ($_SESSION['attempts'] ?? 0) + 1;
            $_SESSION['next_attempt'] = time() + min(30, 2 ** min(5, $_SESSION['attempts']));
            $error = 'Usuario o contraseña incorrectos.';
        }
    }
}
$logged = studyai_authenticated();
$csrf = studyai_csrf();
session_write_close();
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#5145e5">
<title>StudyAI | <?= $logged ? 'Mi espacio de estudio' : 'Iniciar sesión' ?></title>
<style>
:root{--violet:#5545e8;--deep:#3426a3;--ink:#191d32;--muted:#697084;--line:#e4e5ee;--bg:#f6f7fb;--white:#fff;--green:#087a45;--red:#b42318;font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;color:var(--ink);font-size:15px}
*{box-sizing:border-box}body{margin:0;background:var(--bg);line-height:1.5}h1,h2,h3,p{margin:0}button,input,select,textarea{font:inherit}button{cursor:pointer}button:disabled{cursor:default;opacity:.6}button,input,select,textarea{outline-offset:4px}button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:3px solid #a29af9}a{color:inherit}.muted,small{color:var(--muted)}[hidden]{display:none!important}.brand{display:flex;align-items:center;gap:12px;font-size:23px;font-weight:800;letter-spacing:-.9px}.logo{width:43px;height:43px;display:grid;place-items:center;background:linear-gradient(145deg,#8271ff,#4935db);color:white;border-radius:13px;box-shadow:0 6px 15px #4935db38;font-size:25px;letter-spacing:-2px}.primary{border:0;border-radius:12px;background:var(--violet);color:white;padding:14px 21px;font-weight:700;min-height:48px;box-shadow:0 6px 12px #5545e820}.primary:hover:not(:disabled){background:#4435d1}.secondary{border:1px solid var(--line);border-radius:10px;background:white;color:var(--violet);padding:11px 15px;font-weight:650}.secondary:hover:not(:disabled){border-color:#a69df9}.label,label{display:block;font-weight:650;margin:17px 0 7px}input,textarea,select{width:100%;border:1px solid #dcdde8;border-radius:11px;padding:13px 14px;background:#fff;color:var(--ink)}input:focus,textarea:focus,select:focus{border-color:var(--violet)}textarea{min-height:148px;resize:vertical}input::placeholder,textarea::placeholder{color:#9296a5}.hint{font-size:12px;color:var(--muted);margin-top:7px}.error{background:#fff0ef!important;color:#a52821!important}.success{background:#e7f8ee!important;color:#166534!important}.status{border-radius:11px;padding:13px 15px;background:#f0edff;color:#4939c9;margin-top:15px;overflow-wrap:anywhere;white-space:pre-wrap}
.login-layout{min-height:100dvh;display:grid;grid-template-columns:1fr 1fr;background:white}.login-side{padding:40px clamp(32px,6vw,100px);display:flex;flex-direction:column;justify-content:space-between;gap:60px}.login-form{width:100%;max-width:400px;margin:auto}.login-form h1{font-size:clamp(30px,4vw,40px);letter-spacing:-1.7px;line-height:1.15;margin-bottom:10px}.login-form>p{color:var(--muted);margin-bottom:30px}.login-form .primary{width:100%;margin-top:24px}.password-wrap{position:relative}.password-wrap input{padding-right:84px}.password-wrap button{position:absolute;right:7px;top:7px;bottom:7px;background:#f5f3ff;border:0;border-radius:7px;color:var(--deep);font-size:12px;font-weight:700;padding:0 10px}.login-footer{font-size:12px;color:#767b8d}.login-art{margin:16px;border-radius:26px;background:radial-gradient(ellipse at 95% 0%,#9a78fa 0,transparent 46%),linear-gradient(145deg,#2d207c,#5140cc 55%,#6d4de1);color:white;position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:center;padding:clamp(32px,5vw,76px);gap:45px}.login-art h2{font-size:clamp(32px,4.1vw,57px);line-height:1.08;letter-spacing:-2px;max-width:560px}.login-art p{max-width:440px;color:#e7e1ff;font-size:16px;margin-top:17px}.illustration{max-width:440px;background:#ffffff14;border:1px solid #ffffff45;padding:19px;border-radius:20px;box-shadow:0 25px 80px #20105c55;transform:rotate(-3deg);margin-left:6px}.sample{background:white;color:var(--ink);padding:21px;border-radius:15px}.sample-head{display:flex;align-items:center;gap:12px;margin-bottom:18px}.sample-icon{background:#ece9ff;color:var(--violet);border-radius:10px;padding:12px;font-weight:800;font-size:22px}.sample-line{height:9px;background:#e8e6f3;border-radius:10px;margin:11px 0}.sample-line.short{width:65%}.sample-answer{background:#e7f8ee;border:1px solid #b5e7c7;color:#166534;padding:11px;border-radius:9px;margin-top:16px;font-size:13px;font-weight:650}.sample-float{margin:-13px -10px 0 auto;background:#fff;color:var(--ink);padding:13px 17px;border-radius:12px;width:max-content;max-width:100%;box-shadow:0 10px 25px #1c125355;position:relative;transform:rotate(3deg);font-size:13px;font-weight:700}.sample-float span{color:var(--violet);font-size:20px;margin-right:8px}
.app-layout{min-height:100dvh;display:grid;grid-template-columns:245px minmax(0,1fr)}aside{background:white;border-right:1px solid var(--line);padding:29px 19px;display:flex;flex-direction:column;position:sticky;top:0;height:100dvh;gap:32px}aside .brand{padding:0 9px}.nav-label{font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:1.2px;font-weight:700;padding:0 12px;margin-bottom:9px}.mode{width:100%;display:flex;align-items:center;gap:10px;background:none;border:1px solid transparent;border-radius:10px;text-align:left;color:#50566b;padding:12px;margin:3px 0;font-weight:650}.mode[aria-pressed=true]{background:#eeeaff;color:#4c38d3;border-color:#e4ddff}.mode-icon{width:27px;height:27px;border-radius:7px;display:grid;place-items:center;background:#f0eef7;font-size:15px;color:#6758cb}.mode[aria-pressed=true] .mode-icon{background:#ded6ff}.account{margin-top:auto;border-top:1px solid var(--line);padding:17px 4px 0;display:flex;flex-direction:column;gap:12px}.profile{display:flex;align-items:center;gap:10px;overflow-wrap:anywhere}.avatar{width:37px;height:37px;border-radius:50%;background:#ece8ff;color:var(--violet);display:grid;place-items:center;font-weight:800;flex:none}.profile strong{display:block}.logout{width:100%;color:#55586c}.workspace{padding:35px clamp(20px,4vw,60px) 70px;max-width:1300px;width:100%;margin:0 auto}.top{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;gap:12px}.top h1{font-size:29px;letter-spacing:-1.05px}.top small{display:block;margin-top:3px}.hero{background:radial-gradient(ellipse at right top,#9475ff66,transparent 58%),linear-gradient(120deg,#342791,#6447dd);border-radius:21px;padding:28px 32px;display:flex;align-items:center;justify-content:space-between;color:white;margin-bottom:25px;gap:20px;overflow:hidden}.hero h2{font-size:clamp(24px,3vw,33px);letter-spacing:-.9px;line-height:1.17;max-width:580px}.hero p{color:#e5e0ff;margin-top:10px}.hero-mark{font-size:58px;font-weight:800;display:grid;place-items:center;width:100px;height:100px;background:#ffffff19;border:1px solid #ffffff3b;border-radius:25px;transform:rotate(9deg);flex:none}.panel,.question{background:white;border:1px solid var(--line);border-radius:17px;padding:25px;margin:0 0 16px;box-shadow:0 4px 18px #26396106}.panel h2{letter-spacing:-.6px;font-size:21px}.panel-header{margin-bottom:19px}.panel-header p{margin-top:4px}.upload{border:2px dashed #d9d5fa;background:#faf9ff;border-radius:14px;padding:20px;text-align:center}.upload:hover{border-color:#9587f9}.upload label{margin:0;cursor:pointer;color:var(--deep)}.upload input{margin-top:12px;background:white;border:1px solid #e3dffb;max-width:520px;padding:7px}.upload input::file-selector-button{border:0;color:var(--violet);background:#efebff;font-weight:650;padding:9px;border-radius:8px;margin-right:8px;cursor:pointer}.upload-icon{font-size:27px;color:var(--violet);margin-bottom:5px}.fields{display:grid;grid-template-columns:1fr 1fr;gap:16px}.action-row{display:flex;align-items:center;gap:12px;margin-top:21px}.action-row .primary{flex:1}.option{display:flex;align-items:flex-start;gap:10px;width:100%;text-align:left;border:1px solid var(--line);border-radius:10px;background:#fafaff;color:var(--ink);padding:13px;margin:8px 0;overflow-wrap:anywhere}.option.selected{border:2px solid var(--violet);padding:12px;background:#eeecff}.option.correct{background:#dcfce7;border-color:#86efac;color:#166534}.option.wrong{background:#fee2e2;border-color:#fca5a5;color:#991b1b}.option:disabled{opacity:1;cursor:default}.explanation{background:#f0efff;border-radius:10px;padding:14px;margin-top:14px;white-space:pre-wrap;overflow-wrap:anywhere}.question h3{font-size:17px;margin-bottom:12px;overflow-wrap:anywhere}.question p{overflow-wrap:anywhere}.score{font-size:38px;color:var(--violet);font-weight:800}.bar{height:7px;background:#e8e7fa;border-radius:30px;overflow:hidden;margin-top:10px}.bar span{display:block;background:var(--violet);height:100%;transition:width .2s}.nav{display:flex;gap:10px;align-items:center;justify-content:space-between;flex-wrap:wrap}#results{scroll-margin-top:20px}.mobile-account{display:none}
@media(max-width:850px){.login-layout{grid-template-columns:1fr}.login-side{min-height:100dvh;padding:30px 25px;gap:35px}.login-art{display:none}.app-layout{display:block}aside{height:auto;position:static;padding:16px 18px;gap:13px;border-right:0;border-bottom:1px solid var(--line)}aside .brand{padding:0}.nav-label,.account{display:none}.sidebar-top{display:flex;align-items:center;justify-content:space-between;gap:8px}.mobile-account{display:block}.modes{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:5px}.mode{font-size:12px;flex-direction:column;gap:3px;text-align:center;padding:10px 3px;margin:0}.workspace{padding:20px 16px 40px}.hero{padding:23px}.hero-mark{display:none}.top h1{font-size:25px}.panel,.question{padding:19px}}@media(max-width:380px){.fields{grid-template-columns:1fr}.action-row{flex-wrap:wrap}}
</style>
</head>
<body>
<?php if (!$logged): ?>
<div class="login-layout">
<section class="login-side">
<div class="brand"><span class="logo">S</span>StudyAI</div>
<div class="login-form">
<h1>Bienvenido de nuevo</h1>
<p>Inicia sesión para continuar con tu estudio.</p>
<?php if ($error !== ''): ?><div class="status error" role="alert"><?= esc($error) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="action" value="login">
<input type="hidden" name="csrf" value="<?= esc($csrf) ?>">
<label for="usuario">Usuario</label>
<input id="usuario" name="usuario" autocomplete="username" required placeholder="Ingresa tu usuario" maxlength="100">
<label for="password">Contraseña</label>
<div class="password-wrap"><input type="password" id="password" name="password" autocomplete="current-password" required placeholder="Ingresa tu contraseña" maxlength="512"><button id="toggle" type="button" aria-pressed="false">Mostrar</button></div>
<button class="primary" type="submit">Iniciar sesión</button>
</form>
</div>
<div class="login-footer">StudyAI · Acceso privado</div>
</section>
<section class="login-art">
<div><h2>Estudia mejor.<br>Aprende a tu ritmo.</h2><p>Convierte tus documentos en exámenes, practica con explicaciones y resuelve tus dudas con inteligencia artificial.</p></div>
<div class="illustration" aria-hidden="true"><div class="sample"><div class="sample-head"><span class="sample-icon">✓</span><div><strong>Tu próximo examen</strong><br><small>Material de estudio</small></div></div><div class="sample-line"></div><div class="sample-line short"></div><div class="sample-answer">✓ Respuesta explicada</div></div><div class="sample-float"><span>✦</span> Aprende con IA</div></div>
</section>
</div>
<script>const p=document.getElementById('password'),b=document.getElementById('toggle');b.addEventListener('click',()=>{const show=p.type==='password';p.type=show?'text':'password';b.textContent=show?'Ocultar':'Mostrar';b.setAttribute('aria-pressed',String(show))});</script>
<?php else: ?>
<div class="app-layout">
<aside>
<div class="sidebar-top"><div class="brand"><span class="logo">S</span>StudyAI</div><form class="mobile-account" method="post"><input type="hidden" name="action" value="logout"><input type="hidden" name="csrf" value="<?= esc($csrf) ?>"><button class="secondary logout">Salir</button></form></div>
<nav aria-label="Modo de estudio"><div class="nav-label">Mi espacio</div><div class="modes">
<button class="mode" type="button" data-mode="examen" aria-pressed="true"><span class="mode-icon" aria-hidden="true">▤</span>Modo examen</button>
<button class="mode" type="button" data-mode="estudio" aria-pressed="false"><span class="mode-icon" aria-hidden="true">▥</span>Modo estudio</button>
<button class="mode" type="button" data-mode="resolver" aria-pressed="false"><span class="mode-icon" aria-hidden="true">✦</span>Resolver preguntas</button>
</div></nav>
<div class="account"><div class="profile"><span class="avatar" aria-hidden="true">U</span><div><strong><?= esc(studyai_user()) ?></strong><small>Cuenta privada</small></div></div><form method="post"><input type="hidden" name="action" value="logout"><input type="hidden" name="csrf" value="<?= esc($csrf) ?>"><button class="secondary logout">Cerrar sesión</button></form></div>
</aside>
<main class="workspace">
<div class="top"><div><h1>Mi espacio de estudio</h1><small>Elige cómo quieres aprender hoy.</small></div></div>
<section class="hero"><div><h2>Convierte tus apuntes en conocimiento.</h2><p>Prepara tu próximo examen con tus propios materiales y la ayuda de Gemini.</p></div><div class="hero-mark" aria-hidden="true">✦</div></section>
<section class="panel"><div class="panel-header"><h2 id="formTitle">Generar examen</h2><p class="muted" id="modeDescription">Responde las preguntas y obtén tu nota sobre 20.</p></div>
<form id="form" method="post" enctype="multipart/form-data">
<input type="hidden" name="modo" id="modo" value="examen">
<input type="hidden" id="csrf" value="<?= esc($csrf) ?>">
<div class="upload"><div class="upload-icon" aria-hidden="true">↑</div><label for="archivo">Selecciona tu material de estudio</label><p class="hint">PDF, Word, imágenes o TXT · Hasta 8 MB</p><input type="file" id="archivo" name="archivo" accept=".pdf,.docx,.jpg,.jpeg,.png,.webp,.txt"></div>
<label for="texto" id="textLabel">O pega tus apuntes</label><textarea id="texto" name="texto" placeholder="Escribe o pega aquí el contenido..."></textarea>
<div class="fields" id="settings">
<div><label for="cantidad">Cantidad de preguntas</label><select id="cantidad" name="cantidad"><option value="5">5 preguntas</option><option value="10">10 preguntas</option><option value="20">20 preguntas</option><option value="30">30 preguntas</option><option value="40">40 preguntas</option><option value="50">50 preguntas</option></select></div>
<div><label for="nivel">Dificultad</label><select name="nivel" id="nivel"><option>Básico</option><option selected>Intermedio</option><option>Avanzado</option></select></div></div>
<p class="hint" style="margin-top:17px">El material se envía al servidor y a Gemini. No incluyas información confidencial y verifica las respuestas de la IA.</p>
<div class="action-row"><button class="primary" id="submit" type="submit">Generar examen con IA</button><button class="secondary" type="button" id="cancel" hidden>Cancelar</button></div>
<div id="status" role="status" aria-live="polite"></div>
</form></section>
<section id="results" aria-label="Resultados"></section>
</main></div>
<script>
'use strict';
const $=id=>document.getElementById(id), form=$('form'), submit=$('submit'), results=$('results'), status=$('status');
const cancel=$('cancel');let activeAbort=null, elapsedTimer=null;
let mode='examen', busy=false, questions=[], answers=[], current=0, completed=false;
const labels={examen:'Generar examen',estudio:'Generar preguntas de estudio',resolver:'Resolver preguntas'};
function el(tag,cls,text){const node=document.createElement(tag);if(cls)node.className=cls;if(text!==undefined)node.textContent=text;return node}
function msg(text,type=''){status.replaceChildren(el('div','status '+type,text))}
function btn(text,cls,action){const b=el('button',cls,text);b.type='button';b.addEventListener('click',action);return b}
const descriptions={examen:'Responde las preguntas y obtén tu nota sobre 20.',estudio:'Practica y revisa explicaciones inmediatamente.',resolver:'Sube o escribe las preguntas que quieres que la IA responda.'};
function changeMode(next){if(busy)return;mode=next;$('modo').value=next;document.querySelectorAll('.mode').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.mode===next)));$('formTitle').textContent=labels[next];$('modeDescription').textContent=descriptions[next];$('textLabel').textContent=next==='resolver'?'O pega las preguntas que quieres resolver':'O pega tus apuntes';$('settings').hidden=next==='resolver';submit.textContent=labels[next]+' con IA';status.replaceChildren();results.replaceChildren();questions=[];answers=[];current=0;completed=false}
document.querySelectorAll('.mode').forEach(b=>b.addEventListener('click',()=>changeMode(b.dataset.mode)));
function validQuestion(q){return q&&typeof q.pregunta==='string'&&Array.isArray(q.alternativas)&&q.alternativas.length===5&&q.alternativas.every(a=>typeof a==='string')&&Number.isInteger(q.correcta)&&q.correcta>=0&&q.correcta<5&&typeof q.explicacion==='string'}
form.addEventListener('submit',async e=>{
 e.preventDefault();if(busy)return;
 const file=$('archivo').files[0],text=$('texto').value.trim();
 if(!file&&!text){msg('Selecciona un archivo o pega el contenido.','error');return}
 if(file&&file.size>8*1024*1024){msg('El archivo supera los 8 MB.','error');return}
 if(location.protocol!=='https:'&&location.hostname!=='localhost'&&location.hostname!=='127.0.0.1'){msg('Abre la página mediante HTTPS antes de enviar el material.','error');return}
 busy=true;submit.disabled=true;document.querySelectorAll('.mode').forEach(b=>b.disabled=true);submit.textContent='Analizando material…';results.replaceChildren();msg('Gemini está analizando tu material. Espera un momento.');
 const abort=new AbortController(),timer=setTimeout(()=>abort.abort(),180000);
 activeAbort=abort;cancel.hidden=false;const started=Date.now();
 elapsedTimer=setInterval(()=>{submit.textContent='Analizando material… '+Math.floor((Date.now()-started)/1000)+' s'},1000);
 try{
  const data=new FormData(form);data.set('texto',text);data.set('modo',mode);
  const res=await fetch('./generar_examen.php',{method:'POST',headers:{'X-StudyAI-CSRF':$('csrf').value},body:data,credentials:'same-origin',cache:'no-store',signal:abort.signal});
  if(res.status===401){throw new Error('Tu sesión caducó. Recarga la página e inicia sesión nuevamente.')}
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
 }catch(err){msg(abort.signal.aborted?(abort.signal.reason==='user'?'Solicitud cancelada.':'La solicitud tardó demasiado. Intenta con menos preguntas.'):err.message,'error')}
 finally{clearTimeout(timer);clearInterval(elapsedTimer);activeAbort=null;cancel.hidden=true;busy=false;submit.disabled=false;document.querySelectorAll('.mode').forEach(b=>b.disabled=false);submit.textContent=labels[mode]+' con IA'}
});
cancel.addEventListener('click',()=>activeAbort?.abort('user'));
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
 const finish=btn(mode==='estudio'?'Ver resumen':'Finalizar examen','secondary',()=>{if(answers.some(a=>a===null)){msg('Todavía faltan preguntas. Responde todas antes de finalizar.','error');status.scrollIntoView({behavior:'smooth',block:'center'});return}completed=true;renderScore()});
 nav.append(prev,next,finish);results.append(nav);
}
function renderScore(){
 if(!completed)return;results.replaceChildren();const correct=questions.reduce((n,q,i)=>n+(answers[i]===q.correcta?1:0),0);
 const panel=el('div','panel');panel.append(el('h2','','Tu resultado'),el('div','score',(correct*20/questions.length).toFixed(1)+' / 20'),el('p','muted',correct+' correctas · '+(questions.length-correct)+' incorrectas'));
 panel.append(btn('Intentar de nuevo','secondary',()=>{answers=Array(questions.length).fill(null);current=0;completed=false;msg('Nuevo intento.','success');renderQuiz()}));
 results.append(panel);questions.forEach((q,i)=>results.append(questionCard(q,i,true,false)));msg('Examen finalizado. Revisa tus respuestas.','success');results.scrollIntoView({behavior:'smooth'});
}
</script>
<?php endif; ?>
</body></html>
