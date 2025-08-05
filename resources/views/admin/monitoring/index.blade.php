@extends('layouts.app')
@section('title', 'Monitoring GPS Kendaraan')

@section('content')
 @include('partials.toast-success')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="text-primary fw-bold mb-0"><i class="fas fa-map-marked-alt me-2"></i>Monitoring GPS Kendaraan</h4>
        <!-- <span class="badge bg-info text-dark fs-6">Total: {{ count($kendaraans) }} Kendaraan</span> -->
    </div>

    <!-- Peta -->
    <div id="map" class="rounded shadow-sm border border-2 border-light mb-4" style="height: 500px;"></div>

    <!-- Tabel Kendaraan -->
    <div class="card shadow-sm">
        <div class="card-header bg-white border-0">
            <!-- <h5 class="mb-0 text-dark"><i class="fas fa-car me-2"></i>Daftar Kendaraan</h5> -->
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <!-- <tr>
                            <th style="width: 5%;">#</th>
                            <th>Nama Kendaraan</th>
                            <th>Plat Nomor</th>
                            <th>Lokasi (Lat, Long)</th>
                        </tr> -->
                    </thead>
                    <tbody>
                        @forelse ($kendaraans as $index => $k)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $k['nama'] }}</td>
                                <td><span class="badge bg-primary">{{ $k['plat_nomor'] }}</span></td>
                                <td>{{ $k['latitude'] }}, {{ $k['longitude'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <!-- <td colspan="4" class="text-center text-muted">Belum ada data kendaraan.</td> -->
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        const map = L.map('map').setView([0, 0], 2); // Default view

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let markers = [];

        async function fetchLocations() {
            try {
                const response = await fetch(`${window.location.origin}/latest-locations`);
                if (!response.ok) {
                    throw new Error(`HTTP error: ${response.status}`);
                }

                const data = await response.json();

                // Remove existing markers
                markers.forEach(marker => map.removeLayer(marker));
                markers = [];

                // Add new markers
                data.forEach(location => {
                    if (location.latitude && location.longitude) {
                        const marker = L.marker([location.latitude, location.longitude])
                            .bindPopup(`
                                <strong>ID:</strong> ${location.id}<br>
                                <strong>Name:</strong> ${location.name ?? 'Unknown'}
                            `);
                        marker.addTo(map);
                        markers.push(marker);
                    }
                });

                // Center on the first location if exists
                if (data.length > 0) {
                    map.setView([data[0].latitude, data[0].longitude], 13);
                }

            } catch (error) {
                console.error('Error fetching locations:', error);
            }
        }

        // Initial load and refresh every 5 seconds
        fetchLocations();
        setInterval(fetchLocations, 5000);
    </script>
@endpush
