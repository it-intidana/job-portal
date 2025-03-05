document.addEventListener('DOMContentLoaded', function () {
    // Fungsi untuk mendapatkan tab yang aktif
    function getActiveTab() {
        let activeTab = document.querySelector('.nav-link.active').id.replace('-tab', '');
        return activeTab;
    }

    // Event listener untuk tombol ekspor
    document.getElementById('export-btn').addEventListener('click', function () {
        let activeTab = getActiveTab(); // Ambil tab yang aktif saat ini
        let jobId = "{{ $job->mj_id }}"; // Ambil job ID dari Blade template
        console.log('Exporting data for tab:', activeTab); // Debugging
        window.location.href = `/report/export-candidates/${activeTab}?job_id=${jobId}`;
    });

    // Event listener untuk perubahan tab
    document.querySelectorAll('.nav-link').forEach(function (tab) {
        tab.addEventListener('click', function () {
            console.log('Tab changed to:', tab.id.replace('-tab', '')); // Debugging
        });
    });
});