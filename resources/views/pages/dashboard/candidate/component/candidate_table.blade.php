<div class="card shadow mb-3">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Candidate List</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="{{ $tableId }}">
                <thead class="thead-light">
                    <tr>
                        <th>Nama</th>
                        <th>Pendidikan Terakhir</th>
                        <th>Universitas</th>
                        <th>Jurusan</th>
                        <th>Pengalaman</th>
                        <th>Waktu Pemberitahuan</th>
                        <th>Gaji Bulanan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($candidates as $item)
                        <tr>
                            <td class="text-primary" style="text-decoration: underline"
                                onclick="showSidebar('{{ $item->mu_name }}', '{{ $item->profile_image_url }}', '{{ $item->mu_email }}', '{{ $item->mu_mobile }}')">
                                {{ $item->mu_name }}
                            </td>
                            </td>
                            <td>{{ $item->education }}</td>
                            <td>{{ $item->universitas }}</td>
                            <td>{{ $item->jurusan }}</td>
                            <td>{{ $item->experience }}</td>
                            <td>{{ $item->join_notice }}</td>
                            <td>Rp {{ $item->formatted_salary }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No candidates available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>