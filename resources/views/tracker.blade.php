<x-layout title="Value Tracker - NHL IceShares">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <div class="container" style="padding: 4rem 0;">
        <h1 style="text-align: center; margin-bottom: 2rem;">Market Analytics</h1>

        <div class="card" style="margin-bottom: 4rem;">
            <canvas id="marketChart" width="800" height="400"></canvas>
        </div>

        <h2 style="margin-bottom: 2rem;">Category Performance</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            @foreach($categories as $index => $cat)
                <div class="card">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                        <h3 style="font-size: 1.1rem; margin: 0;">{{ $cat->name }}</h3>
                        <!-- Mock trend -->
                        <span style="color: #4caf50; font-weight: 700;">▲ 1{{ rand(2, 9) }}%</span>
                    </div>
                    <p class="text-muted" style="font-size: 0.9rem;">{{ $cat->tagline }}</p>
                    <div style="margin-top: 1rem;">
                        <span class="text-muted" style="font-size: 0.8rem;">Current Trading Vol.</span>
                        <div style="font-weight: 600;">High</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        const ctx = document.getElementById('marketChart').getContext('2d');
        const chartData = {
            labels: {!! json_encode($labels) !!},
            datasets: {!! json_encode($datasets) !!}
        };

        new Chart(ctx, {
            type: 'line',
            data: chartData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: { color: '#111827' }
                    }
                },
                scales: {
                    y: {
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: { color: '#4b5563' }
                    },
                    x: {
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: { color: '#4b5563' }
                    }
                }
            }
        });
    </script>
</x-layout>