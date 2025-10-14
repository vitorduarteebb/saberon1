

<?php $__env->startSection('title', 'Aparência - Configurações'); ?>

<?php $__env->startSection('content'); ?>
<div class="main-content">
    <div class="page-header">
        <div class="page-title">
            <h1>Aparência</h1>
            <p>Personalizar cores, logos e temas do sistema</p>
        </div>
    </div>

    <div class="content-grid compact">
        <!-- Configurações de Tema -->
        <div class="content-card">
            <div class="card-header">
                <h3>Tema do Sistema</h3>
            </div>
            <div class="card-content">
                <div class="theme-options">
                    <div class="theme-option active" onclick="selectTheme(this,'escuro')">
                        <div class="theme-preview dark-theme">
                            <div class="preview-header"></div>
                            <div class="preview-content"></div>
                        </div>
                        <h4>Tema Escuro</h4>
                        <p>Padrão do sistema</p>
                    </div>
                    <div class="theme-option" onclick="selectTheme(this,'claro')">
                        <div class="theme-preview light-theme">
                            <div class="preview-header"></div>
                            <div class="preview-content"></div>
                        </div>
                        <h4>Tema Claro</h4>
                        <p>Interface mais clara</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cores Personalizadas -->
        <div class="content-card">
            <div class="card-header">
                <h3>Cores Personalizadas</h3>
            </div>
            <div class="card-content">
                <div class="color-settings two-cols">
                    <div class="color-group">
                        <label>Cor Primária</label>
                        <div class="color-input-group">
                            <input type="color" value="#60a5fa" class="color-picker" oninput="syncHex(this,0)">
                            <input type="text" value="#60a5fa" class="color-text" oninput="syncPicker(this,0)">
                        </div>
                    </div>
                    <div class="color-group">
                        <label>Cor Secundária</label>
                        <div class="color-input-group">
                            <input type="color" value="#3b82f6" class="color-picker" oninput="syncHex(this,1)">
                            <input type="text" value="#3b82f6" class="color-text" oninput="syncPicker(this,1)">
                        </div>
                    </div>
                    <div class="color-group">
                        <label>Cor de Destaque</label>
                        <div class="color-input-group">
                            <input type="color" value="#ec4899" class="color-picker" oninput="syncHex(this,2)">
                            <input type="text" value="#ec4899" class="color-text" oninput="syncPicker(this,2)">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Logo e Branding -->
        <div class="content-card">
            <div class="card-header">
                <h3>Logo e Branding</h3>
            </div>
            <div class="card-content">
                <div class="logo-settings">
                    <div class="logo-upload">
                        <div class="logo-preview">
                            <img src="<?php echo e(asset('LOGO SABER ON - AZUL.png')); ?>" alt="Logo Atual">
                        </div>
                        <div class="upload-actions">
                            <button class="btn btn-primary" onclick="document.getElementById('logo-input').click()">
                                <i class="fas fa-upload"></i>
                                Alterar Logo
                            </button>
                            <button class="btn btn-secondary" onclick="removeLogo()">
                                <i class="fas fa-trash"></i>
                                Remover
                            </button>
                            <input type="file" id="logo-input" accept="image/*" style="display:none" onchange="uploadLogo(this)">
                        </div>
                    </div>
                    <div class="branding-settings">
                        <div class="form-group">
                            <label>Nome da Empresa</label>
                            <input type="text" id="nome-empresa" value="Saber ON" placeholder="Nome da empresa">
                        </div>
                        <div class="form-group">
                            <label>Slogan</label>
                            <input type="text" id="slogan" value="Educação Online" placeholder="Slogan da empresa">
                        </div>
                        <div class="form-actions" style="margin-top:1rem;display:flex;gap:.5rem;justify-content:flex-end;">
                            <button class="btn btn-secondary" onclick="loadAparencia()">Cancelar</button>
                            <button class="btn btn-primary" onclick="saveAparencia()">Salvar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 2rem;
}

.page-title h1 {
    font-size: 2rem;
    font-weight: 700;
    color: white;
    margin-bottom: 0.5rem;
}

.page-title p {
    color: #9ca3af;
    font-size: 1rem;
}

.content-grid {
    display: grid;
    gap: 1.25rem;
}
.content-grid.compact .content-card { margin-bottom: 0; }

.content-card {
    background: #1a1a1a;
    border: 1px solid #374151;
    border-radius: 1rem;
    overflow: hidden;
}

.card-header {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #374151;
}

.card-header h3 {
    color: white;
    font-size: 1.25rem;
    font-weight: 600;
}

.card-content { padding: 1rem 1.25rem; }

.theme-options { display: grid; grid-template-columns: repeat(2, minmax(180px, 1fr)); gap: 1rem; }

.theme-option { text-align: center; padding: .75rem; border: 2px solid #374151; border-radius: .5rem; cursor: pointer; transition: all .2s; }

.theme-option.active {
    border-color: #60a5fa;
}

.theme-option:hover {
    border-color: #60a5fa;
}

.theme-preview {
    width: 100%;
    height: 120px;
    border-radius: 0.5rem;
    margin-bottom: 1rem;
    overflow: hidden;
}

.dark-theme {
    background: #1a1a1a;
}

.light-theme {
    background: #f8fafc;
}

.preview-header {
    height: 30%;
    background: #000;
}

.light-theme .preview-header {
    background: #e2e8f0;
}

.preview-content {
    height: 70%;
    background: #2a2a2a;
}

.light-theme .preview-content {
    background: #ffffff;
}

.theme-option h4 {
    color: white;
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.theme-option p {
    color: #9ca3af;
    font-size: 0.875rem;
}

.color-settings { display: grid; gap: 1rem; }
.color-settings.two-cols { grid-template-columns: repeat(2, minmax(220px, 1fr)); }

.color-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.color-group label {
    color: #e5e7eb;
    font-weight: 500;
    font-size: 0.875rem;
}

.color-input-group { display: grid; grid-template-columns: 60px 1fr; gap: .5rem; align-items: center; }

.color-picker {
    width: 3rem;
    height: 2.5rem;
    border: none;
    border-radius: 0.5rem;
    cursor: pointer;
}

.color-text {
    flex: 1;
    padding: 0.75rem;
    background: #2a2a2a;
    border: 1px solid #374151;
    border-radius: 0.5rem;
    color: white;
    font-size: 0.875rem;
}

.logo-settings { display: grid; grid-template-columns: 1fr 2fr; gap: 1.25rem; align-items: start; }

.logo-upload {
    text-align: center;
}

.logo-preview {
    width: 150px;
    height: 150px;
    background: #2a2a2a;
    border: 1px solid #374151;
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    overflow: hidden;
}

.logo-preview img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.upload-actions {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.branding-settings {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group label {
    color: #e5e7eb;
    font-weight: 500;
    font-size: 0.875rem;
}

.form-group input {
    padding: 0.75rem;
    background: #2a2a2a;
    border: 1px solid #374151;
    border-radius: 0.5rem;
    color: white;
    font-size: 0.875rem;
}

.form-group input:focus {
    outline: none;
    border-color: #60a5fa;
}
</style>
<script>
let selectedTheme = 'escuro';
function selectTheme(el, theme){
  selectedTheme = theme;
  document.querySelectorAll('.theme-option').forEach(o=>o.classList.remove('active'));
  el.classList.add('active');
}
function syncHex(picker, idx){
  document.querySelectorAll('.color-text')[idx].value = picker.value;
}
function syncPicker(text, idx){
  const val = text.value;
  if(/^#[0-9A-Fa-f]{6}$/.test(val)) document.querySelectorAll('.color-picker')[idx].value = val;
}
async function loadAparencia(){
  try{
    const r = await fetch('/api/config/aparencia');
    const j = await r.json();
    if(j.success && j.data){
      const d = j.data;
      document.querySelectorAll('.theme-option').forEach(el=>el.classList.remove('active'));
      if(d.tema === 'claro') { document.querySelector('.theme-option:nth-child(2)').classList.add('active'); selectedTheme='claro'; }
      else { document.querySelector('.theme-option:nth-child(1)').classList.add('active'); selectedTheme='escuro'; }
      document.querySelectorAll('.color-picker')[0].value = d.cor_primaria || '#60a5fa';
      document.querySelectorAll('.color-text')[0].value = d.cor_primaria || '#60a5fa';
      document.querySelectorAll('.color-picker')[1].value = d.cor_secundaria || '#3b82f6';
      document.querySelectorAll('.color-text')[1].value = d.cor_secundaria || '#3b82f6';
      document.querySelectorAll('.color-picker')[2].value = d.cor_destaque || '#ec4899';
      document.querySelectorAll('.color-text')[2].value = d.cor_destaque || '#ec4899';
      document.getElementById('nome-empresa').value = d.nome_empresa || 'Saber ON';
      document.getElementById('slogan').value = d.slogan || 'Educação Online';
      if(d.logo_url){
        const img = document.querySelector('.logo-preview img');
        if(img){ img.src = d.logo_url; }
      }
    }
  }catch(e){ console.log(e); }
}

async function saveAparencia(){
  const tema = selectedTheme;
  const body = {
    tema,
    cor_primaria: document.querySelectorAll('.color-text')[0].value,
    cor_secundaria: document.querySelectorAll('.color-text')[1].value,
    cor_destaque: document.querySelectorAll('.color-text')[2].value,
    nome_empresa: document.getElementById('nome-empresa').value,
    slogan: document.getElementById('slogan').value,
  };
  const r = await fetch('/api/config/aparencia', { method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json'}, body: JSON.stringify(body)});
  const j = await r.json();
  if(j.success){ alert('Aparência salva!'); }
  else alert('Erro ao salvar');
}

async function uploadLogo(input){
  if(!input.files[0]) return;
  const fd = new FormData();
  fd.append('logo', input.files[0]);
  const r = await fetch('/api/config/aparencia/logo', { method:'POST', body: fd });
  const j = await r.json();
  if(j.success){
    const img = document.querySelector('.logo-preview img');
    if(img){ img.src = j.url; }
  } else alert('Erro ao enviar logo');
}

async function removeLogo(){
  const r = await fetch('/api/config/aparencia/logo', { method:'DELETE' });
  const j = await r.json();
  if(j.success){
    const img = document.querySelector('.logo-preview img');
    if(img){ img.src = '<?php echo e(asset('LOGO SABER ON - AZUL.png')); ?>'; }
  }
}

document.addEventListener('DOMContentLoaded', loadAparencia);
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\oem\OneDrive\Área de Trabalho\saberon2\resources\views\admin\config\aparencia.blade.php ENDPATH**/ ?>