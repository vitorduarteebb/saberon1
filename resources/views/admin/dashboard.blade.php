@extends('layouts.admin')

@section('title', 'Dashboard - Saber ON')


@section('content')
<main class="main">
    <h1 class="greeting" style="max-width:1400px;margin:0 auto 2rem;padding:0 2rem;">Olá, {{ $user ? substr($user->name, 0, 2) : 'Admin' }}!</h1>
    
    <!-- Alunos Card -->
    <div class="alunos-card">
        <div class="alunos-header">
            <div>
                <h3 class="card-title">Alunos</h3>
                <div class="card-number">{{ $stats['total_usuarios'] ?? 0 }}</div>
                <div class="card-subtitle">{{ $stats['novos_usuarios'] ?? 0 }} nas últimas 4 semanas</div>
            </div>
            <div class="alunos-stats">
                <div class="trend">
                    <i class="fas fa-chart-line"></i>
                    <span>100%</span>
                </div>
                <button class="ver-relatorios-btn" onclick="window.location.href='{{ route('relatorios') }}'">
                    <i class="fas fa-chart-bar"></i>
                    Ver relatórios
                </button>
            </div>
        </div>
    </div>

    <!-- Dashboard Grid -->
    <div class="dashboard-grid">
        <!-- Chart Section -->
        <div class="chart-section">
            <div class="chart-container" style="height: 320px; padding: 0 8px;">
                <h3 class="chart-title">Atividade Mensal</h3>
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>

        <!-- Metrics Section -->
        <div class="metrics-section">
            <!-- Certificados Card -->
            <div class="metric-card">
                <div class="metric-info">
                    <h3>certificados emitidos</h3>
                    <div class="number">{{ $stats['certificates_issued'] ?? 0 }}</div>
                </div>
                <div class="metric-icons">
                    <i class="fas fa-check-circle"></i>
                    <i class="fas fa-paper-plane"></i>
                </div>
            </div>
            
            <!-- Emails Invalidos Card -->
            <div class="metric-card">
                <div class="metric-info">
                    <h3>Emails inválidos</h3>
                    <div class="number">{{ $stats['invalid_emails'] ?? 0 }}</div>
                </div>
                <div class="metric-icons">
                    <i class="fas fa-envelope"></i>
                </div>
            </div>
            
            <!-- Interações Card -->
            <div class="metric-card">
                <div class="metric-info">
                    <h3>interações</h3>
                    <div class="number">{{ $stats['interactions'] ?? '-' }}</div>
                </div>
                <div class="metric-icons">
                    <i class="fas fa-paper-plane"></i>
                </div>
            </div>
            
            <!-- Acessos Section -->
            <div class="acessos-section">
                <div class="acessos-header">
                    <h3 class="chart-title">Acessos</h3>
                    <div class="acessos-total">{{ $stats['accesses_30_days'] ?? 0 }}</div>
                    <div class="acessos-subtitle">Nos últimos 30 dias</div>
                </div>
                
                @if(isset($accessData) && is_array($accessData))
                    @foreach($accessData as $period => $data)
                    <div class="acesso-item">
                        <span class="acesso-label">{{ $period }}</span>
                        <div class="progress-bar">
                            <div class="progress-fill {{ $data['color'] ?? 'bg-blue-500' }}" style="width: {{ $data['percentage'] ?? 0 }}%"></div>
                        </div>
                        <span class="acesso-value">{{ $data['count'] ?? 0 }} {{ $data['percentage'] ?? 0 }}%</span>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <!-- Rankings -->
    <div class="rankings-grid">
        <!-- Ranking de Pontos -->
        <div class="ranking-card">
            <h3 class="ranking-title">Ranking de pontos</h3>
            <p class="ranking-subtitle">Pontos em progressões</p>
            <div class="ranking-list">
                @if(isset($rankingPoints) && is_array($rankingPoints))
                    @foreach($rankingPoints as $index => $user)
                    <div class="ranking-item">
                        <div class="ranking-avatar {{ $index == 0 ? 'gold' : ($index == 1 ? 'silver' : ($index == 2 ? 'bronze' : '')) }}">
                            {{ substr($user['name'] ?? 'U', 0, 1) }}
                        </div>
                        <div class="ranking-name">{{ $index + 1 }}. {{ $user['name'] ?? 'Usuário' }}</div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
        
        <!-- Ranking de Engajamento -->
        <div class="ranking-card">
            <h3 class="ranking-title">Ranking de engajamento</h3>
            <p class="ranking-subtitle">Aulas assistidas por aluno</p>
            <div class="ranking-list">
                @if(isset($rankingEngagement) && is_array($rankingEngagement))
                    @foreach($rankingEngagement as $index => $user)
                    <div class="ranking-item">
                        <div class="ranking-avatar {{ $index == 0 ? 'gold' : ($index == 1 ? 'silver' : ($index == 2 ? 'bronze' : '')) }}">
                            {{ substr($user['name'] ?? 'U', 0, 1) }}
                        </div>
                        <div class="ranking-name">{{ $index + 1 }}. {{ $user['name'] ?? 'Usuário' }}</div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = @json($months ?? []);
const usersData = @json($seriesUsers ?? []);
const favsData  = @json($seriesFavs ?? []);
const ctx = document.getElementById('monthlyChart')?.getContext('2d');
if (ctx){
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels,
      datasets: [
        { label: 'Usuários', data: usersData, backgroundColor: getComputedStyle(document.documentElement).getPropertyValue('--color-primary').trim() || '#60a5fa', borderRadius: 6, maxBarThickness: 22 },
        { label: 'Favoritos', data: favsData, backgroundColor: '#ef4444', borderRadius: 6, maxBarThickness: 18 }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: true,
      plugins: { legend: { labels: { color: '#e5e7eb' } } },
      scales: {
        x: { ticks: { color: '#9ca3af' }, grid: { display: false } },
        y: { ticks: { color: '#9ca3af' }, grid: { color: 'rgba(148,163,184,.15)' }, beginAtZero: true }
      }
    }
  });
}
</script>
@endpush