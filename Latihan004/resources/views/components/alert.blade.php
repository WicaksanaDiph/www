<!-- Mendefinisikan properti default untuk komponen ini. Jika tidak diisi saat dipanggil, otomatis bernilai 'info' -->
@props(['type' => 'info'])

<!-- Inline CSS yang akan berubah warnanya secara dinamis berdasarkan nilai $type -->
<div style="padding: 12px; margin-bottom: 15px; border-radius: 4px;
    background-color: {{ $type === 'warning' ? '#fff3cd' : '#d1e7dd' }};
    color: {{ $type === 'warning' ? '#664d03' : '#0f5132' }};">
    
    <!-- Variable $slot adalah tempat khusus di mana konten di antara tag pembuka &lt;x-alert&gt; dan penutup &lt;/x-alert&gt; akan dirender -->
    {{ $slot }}
</div>