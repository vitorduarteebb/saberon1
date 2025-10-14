@extends('layouts.admin')

@section('title', 'Usuários • Exportações - Saber ON')

@section('content')
<div class="container" style="max-width:1080px;margin:0 auto;padding:24px 16px;">
    <h1 class="page-title">Exportações</h1>
    <div class="tabs" style="display:flex;gap:1.5rem;border-bottom:1px solid #2a2a2a;margin-bottom:1rem;">
        <a class="tab" href="{{ route('usuarios.index') }}">Usuários</a>
        <a class="tab" href="{{ route('usuarios.tags') }}">Tags</a>
        <a class="tab active" href="{{ route('usuarios.exportacoes') }}">Exportações</a>
    </div>
    <div class="segment" style="background:#141414;border:1px solid #2a2a2a;border-radius:12px;padding:16px;">
        <p style="color:#9ca3af;margin:0;">Em breve: exportar CSV/Excel com filtros, campos selecionáveis e agendamento.</p>
    </div>
</div>
@endsection


