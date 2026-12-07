@extends('layouts.app')

@section('title', 'Data Siswa | StarPoin')
@section('page-title', 'Data Siswa')

@section('content')

<div class="student-wrapper">

    {{-- FILTER KELAS --}}
    <div class="student-class-filter-card">

        <div class="student-filter-top">
            <div class="student-filter-heading">
                <h3>Filter Kelas</h3>
                <p>Pilih tingkat kelas untuk melihat daftar siswa</p>
            </div>
        </div>

        <div class="student-class-filter">

            <button type="button"
                class="class-filter-btn active"
                data-kelas="semua">
                Semua Kelas
            </button>

            <button type="button"
                class="class-filter-btn"
                data-kelas="7">
                Kelas 7
            </button>

            <button type="button"
                class="class-filter-btn"
                data-kelas="8">
                Kelas 8
            </button>

            <button type="button"
                class="class-filter-btn"
                data-kelas="9">
                Kelas 9
            </button>

        </div>

        <div class="student-subclass-filter"
            id="subclassFilter"
            style="display: none;">
        </div>

    </div>


    {{-- DAFTAR SISWA --}}
    <div class="student-table-card">

        <div class="student-table-header">

            <div>
                <h3>Daftar Siswa</h3>
                <p id="studentDescription">
                    Menampilkan siswa dari semua kelas
                </p>
            </div>

            <div class="student-search">
                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="searchStudent"
                    placeholder="Cari nama atau NISN siswa...">
            </div>

        </div>


        <div class="student-table-wrapper">

            <table class="student-table" id="studentTable">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>NISN</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Jenis Kelamin</th>
                        <th>Total Poin</th>
                    </tr>
                </thead>

                <tbody id="studentTableBody">

                    @forelse ($siswa as $item)
                        @php
                            $namaKelas = (string) $item->nama_kelas;
                            $tingkat = (string) $item->tingkat;

                            $subkelas = str_starts_with($namaKelas, $tingkat)
                                ? $namaKelas
                                : $tingkat . $namaKelas;

                            $inisial = collect(explode(' ', trim($item->nama_lengkap)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($kata) => strtoupper(substr($kata, 0, 1)))
                                ->implode('');
                        @endphp

                        <tr
                            data-id="{{ $item->id }}"
                            data-kelas="{{ $tingkat }}"
                            data-subkelas="{{ $subkelas }}"
                        >
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nisn }}</td>
                            <td>
                                <div class="student-name">
                                    <div class="student-avatar">{{ $inisial }}</div>
                                    <span>{{ $item->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="student-class-badge">{{ $subkelas }}</span>
                            </td>
                            <td>{{ $item->jenis_kelamin }}</td>
                            <td>
                                <span class="student-point">{{ $item->poin_saat_ini }}</span>
                            </td>
                        </tr>
                    @empty
                    @endforelse

                </tbody>

            </table>


            {{-- DATA KOSONG --}}
            <div class="student-empty" id="studentEmpty" style="display: none;">
                <i class="fa-solid fa-users"></i>
                <h3>Data siswa tidak ditemukan</h3>
                <p>
                    Coba gunakan kata kunci atau filter kelas yang berbeda.
                </p>
            </div>

        </div>


        {{-- FOOTER TABEL --}}
        <div class="student-table-footer">

            <span id="studentCount">
                Menampilkan {{ $siswa->count() }} siswa
            </span>

            <div class="student-pagination" id="studentPagination">

                <button type="button" id="prevPage" disabled>
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <div id="paginationNumbers"></div>

                <button type="button" id="nextPage" disabled>
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

            </div>

        </div>

    </div>

</div>

@endsection


@push('styles')
<style>

/* INFORMASI HAK AKSES GURU */

.teacher-student-info {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 18px 20px;
}

.teacher-student-info-icon {
    width: 45px;
    height: 45px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #eef0ff;
    color: #30318b;
    border-radius: 12px;
    font-size: 19px;
}

.teacher-student-info h4 {
    margin: 0 0 5px;
    color: #252641;
    font-size: 14px;
    font-weight: 700;
}

.teacher-student-info p {
    margin: 0;
    color: #85869a;
    font-size: 12px;
    line-height: 1.6;
}

.pagination-dots {
    min-width: 22px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: var(--text-muted, #85869a);
    font-size: 11px;
    font-weight: 700;
    user-select: none;
}

@media (max-width: 600px) {
    .teacher-student-info {
        align-items: flex-start;
    }
}

</style>
@endpush


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchStudent = document.getElementById('searchStudent');
    const studentTable = document.getElementById('studentTable');
    const studentTableBody = document.getElementById('studentTableBody');
    const studentEmpty = document.getElementById('studentEmpty');
    const studentCount = document.getElementById('studentCount');
    const studentDescription = document.getElementById('studentDescription');
    const subclassFilter = document.getElementById('subclassFilter');

    const prevPage = document.getElementById('prevPage');
    const nextPage = document.getElementById('nextPage');
    const paginationNumbers = document.getElementById('paginationNumbers');

    let selectedClass = 'semua';
    let selectedSubclass = 'semua';
    let currentPage = 1;

    const dataPerHalaman = 10;

    // DAFTAR RUANGAN DARI DATABASE
    const daftarSubkelas = @json($daftarSubkelas);


    // FILTER SUBKELAS
    function tampilkanSubkelas(kelas) {

        subclassFilter.innerHTML = '';

        if (kelas === 'semua') {
            subclassFilter.style.display = 'none';
            return;
        }

        const listKelas = daftarSubkelas[kelas] || [];
        if (listKelas.length === 0) {
            subclassFilter.style.display = 'none';
            return;
        }

        subclassFilter.style.display = 'flex';

        const tombolSemua = document.createElement('button');

        tombolSemua.type = 'button';
        tombolSemua.className = 'subclass-filter-btn active';
        tombolSemua.dataset.subkelas = 'semua';
        tombolSemua.textContent = 'Semua Kelas ' + kelas;

        subclassFilter.appendChild(tombolSemua);

        listKelas.forEach(function (subkelas) {

            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'subclass-filter-btn';
            button.dataset.subkelas = subkelas;
            button.textContent = 'Kelas ' + subkelas;

            subclassFilter.appendChild(button);

        });

        subclassFilter.querySelectorAll('.subclass-filter-btn').forEach(function (button) {

            button.addEventListener('click', function () {

                subclassFilter.querySelectorAll('.subclass-filter-btn').forEach(function (btn) {
                    btn.classList.remove('active');
                });

                this.classList.add('active');

                selectedSubclass = this.dataset.subkelas;
                currentPage = 1;

                filterStudent();

            });

        });

    }


    // AMBIL DATA SESUAI FILTER
    function getFilteredRows() {

        const keyword = searchStudent.value.toLowerCase().trim();

        const rows = Array.from(
            studentTableBody.querySelectorAll('tr')
        );

        return rows.filter(function (row) {

            const classMatch =
                selectedClass === 'semua' ||
                row.dataset.kelas === selectedClass;

            const subclassMatch =
                selectedSubclass === 'semua' ||
                row.dataset.subkelas === selectedSubclass;

            const searchMatch =
                row.innerText.toLowerCase().includes(keyword);

            return classMatch && subclassMatch && searchMatch;

        });

    }


    // FILTER DAN TAMPILKAN DATA
    function filterStudent() {

        const allRows = Array.from(
            studentTableBody.querySelectorAll('tr')
        );

        const filteredRows = getFilteredRows();

        const totalData = filteredRows.length;
        const totalHalaman = Math.ceil(totalData / dataPerHalaman);

        if (totalHalaman === 0) {
            currentPage = 1;
        } else if (currentPage > totalHalaman) {
            currentPage = totalHalaman;
        }

        const mulai = (currentPage - 1) * dataPerHalaman;
        const akhir = mulai + dataPerHalaman;

        const visibleRows = filteredRows.slice(mulai, akhir);

        allRows.forEach(function (row) {
            row.style.display = 'none';
        });

        visibleRows.forEach(function (row, index) {
            row.style.display = '';
            row.cells[0].textContent = mulai + index + 1;
        });

        studentTable.style.display =
            totalData > 0 ? 'table' : 'none';

        studentEmpty.style.display =
            totalData > 0 ? 'none' : 'block';

        const dataAwal = totalData === 0 ? 0 : mulai + 1;
        const dataAkhir = Math.min(akhir, totalData);

        studentCount.textContent =
            `Menampilkan ${dataAwal}–${dataAkhir} dari ${totalData} siswa`;


        // DESKRIPSI FILTER
        let classText;

        if (selectedClass === 'semua') {
            classText = 'semua kelas';
        } else if (selectedSubclass === 'semua') {
            classText = 'semua siswa kelas ' + selectedClass;
        } else {
            classText = 'kelas ' + selectedSubclass;
        }

        studentDescription.textContent =
            'Menampilkan siswa dari ' + classText;

        renderPagination(totalHalaman);

    }


    // PAGINATION RINGKAS DENGAN ELLIPSIS
    function getPaginationItems(currentPage, totalPages) {
        if (totalPages <= 5) {
            return Array.from({ length: totalPages }, (_, idx) => idx + 1);
        }

        const items = [1];
        const start = Math.max(2, currentPage - 1);
        const end = Math.min(totalPages - 1, currentPage + 1);

        if (start > 2) {
            items.push('...');
        }

        for (let page = start; page <= end; page++) {
            items.push(page);
        }

        if (end < totalPages - 1) {
            items.push('...');
        }

        items.push(totalPages);
        return items;
    }

    function renderPagination(totalHalaman) {

        paginationNumbers.innerHTML = '';

        const pageItems = getPaginationItems(currentPage, totalHalaman);

        pageItems.forEach(function (item) {

            if (item === '...') {
                const dots = document.createElement('span');
                dots.textContent = '...';
                dots.className = 'pagination-dots';
                dots.setAttribute('aria-hidden', 'true');
                paginationNumbers.appendChild(dots);
                return;
            }

            const button = document.createElement('button');

            button.type = 'button';
            button.textContent = item;
            button.className = 'pagination-number';

            if (item === currentPage) {
                button.classList.add('active');
            }

            button.addEventListener('click', function () {

                currentPage = item;
                filterStudent();

            });

            paginationNumbers.appendChild(button);

        });

        prevPage.disabled = currentPage <= 1;

        nextPage.disabled =
            totalHalaman === 0 || currentPage >= totalHalaman;

        document.getElementById('studentPagination').style.display =
            totalHalaman > 1 ? 'flex' : 'none';

    }


    // HALAMAN SEBELUMNYA
    prevPage.addEventListener('click', function () {

        if (currentPage > 1) {
            currentPage--;
            filterStudent();
        }

    });


    // HALAMAN SELANJUTNYA
    nextPage.addEventListener('click', function () {

        const totalHalaman = Math.ceil(getFilteredRows().length / dataPerHalaman);

        if (currentPage < totalHalaman) {
            currentPage++;
            filterStudent();
        }

    });


    // FILTER KELAS
    document.querySelectorAll('.class-filter-btn').forEach(function (button) {

        button.addEventListener('click', function () {

            document.querySelectorAll('.class-filter-btn').forEach(function (btn) {
                btn.classList.remove('active');
            });

            this.classList.add('active');

            selectedClass = this.dataset.kelas;
            selectedSubclass = 'semua';
            currentPage = 1;

            tampilkanSubkelas(selectedClass);
            filterStudent();

        });

    });


    // PENCARIAN
    searchStudent.addEventListener('input', function () {

        currentPage = 1;
        filterStudent();

    });


    // TAMPILKAN DATA PERTAMA KALI
    filterStudent();

});
</script>
@endpush