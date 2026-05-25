import './bootstrap';

import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';

window.Alpine = Alpine;
Alpine.plugin(focus);

const actionSvgIcons = {
    show: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>',
    edit: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>',
    delete: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>',
};

window.createActionColumn = function(routeUrls, options = {}) {
    const showTitle = options.showTitle || 'Detail';
    const editTitle = options.editTitle || 'Edit';
    return {
        title: 'Aksi',
        field: 'id',
        width: 120,
        hozAlign: 'center',
        headerSort: false,
        responsive: 0,
        formatter: function(cell) {
            const id = cell.getValue();
            const showUrl = routeUrls.show ? routeUrls.show.replace('__ID__', id) : null;
            const editUrl = routeUrls.edit ? routeUrls.edit.replace('__ID__', id) : null;
            let html = '<div class="flex items-center justify-center gap-2">';
            if (showUrl) {
                html += '<a href="' + showUrl + '" class="text-gray-400 hover:text-orange-500" title="' + showTitle + '">' + actionSvgIcons.show + '</a>';
            }
            if (editUrl) {
                html += '<a href="' + editUrl + '" class="text-gray-400 hover:text-orange-500" title="' + editTitle + '">' + actionSvgIcons.edit + '</a>';
            }
            html += '<button onclick="confirmDelete(' + id + ')" class="text-gray-400 hover:text-red-500" title="Hapus">' + actionSvgIcons.delete + '</button>';
            return html + '</div>';
        }
    };
};

window.statusBadgeFormatter = function(colors) {
    return function(cell) {
        const v = cell.getValue();
        const c = (colors && colors[v]) || (v === 'Aktif' || v === 'Hadir' || v === 'Lulus' || v === 'Ya') ? '#22C55E' : '#EF4444';
        return '<span style="display:inline-block;padding:2px 10px;border-radius:9999px;font-size:0.75rem;font-weight:600;color:#fff;background:' + c + '">' + (v || '-') + '</span>';
    };
};

window.jkBadgeFormatter = function() {
    return function(cell) {
        const v = cell.getValue();
        const color = v === 'L' ? '#3B82F6' : '#EC4899';
        return '<span style="display:inline-block;padding:2px 10px;border-radius:9999px;font-size:0.75rem;font-weight:600;color:#fff;background:' + color + '">' + (v || '-') + '</span>';
    };
};

window.nilaiColorFormatter = function() {
    return function(cell) {
        const v = cell.getValue();
        const color = v >= 75 ? '#22C55E' : '#EF4444';
        return '<span style="font-weight:600;color:' + color + '">' + v + '</span>';
    };
};

window.semesterFormatter = function() {
    return function(cell) {
        return 'Semester ' + cell.getValue();
    };
};

window.createSiswaColumns = function(routeUrls) {
    return [
        { title: 'No', field: 'id', width: 60, hozAlign: 'center', formatter: 'rownum', responsive: 0 },
        { title: 'NISN / NIS', field: 'nisn', width: 150, formatter: function(cell) {
            const d = cell.getData();
            return '<span class="font-medium">' + (d.nisn || '-') + '</span> / <span>' + (d.nis || '-') + '</span>';
        }, responsive: 2 },
        { title: 'Nama Lengkap', field: 'nama_lengkap', widthGrow: 2, formatter: function(cell) {
            return '<span class="font-medium text-gray-900">' + (cell.getValue() || '-') + '</span>';
        }, responsive: 0 },
        { title: 'JK', field: 'jenis_kelamin', width: 60, hozAlign: 'center', formatter: jkBadgeFormatter(), responsive: 1 },
        { title: 'Tempat, Tgl Lahir', field: 'tempat_lahir', width: 180, formatter: function(cell) {
            const d = cell.getData();
            const tgl = d.tanggal_lahir ? new Date(d.tanggal_lahir).toLocaleDateString('id-ID', {day:'2-digit',month:'2-digit',year:'numeric'}) : '-';
            return (d.tempat_lahir || '-') + ', ' + tgl;
        }, responsive: 3 },
        { title: 'Status', field: 'status', width: 100, hozAlign: 'center', formatter: statusBadgeFormatter({ 'Aktif': '#22C55E', 'Tidak Aktif': '#EF4444' }), responsive: 2 },
        createActionColumn(routeUrls),
    ];
};

Alpine.data('dataTable', (config) => ({
    table: null,
    columns: config.columns || [],
    ajaxUrl: config.ajaxUrl,
    initialSort: config.initialSort || [{ column: 'id', dir: 'desc' }],
    pageSize: config.pageSize || 10,
    searchable: config.searchable || [],
    filters: config.filters || {},
    rowClickUrl: null,
    searchQuery: '',

    init() {
        const self = this;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const extraFilters = this.filters;

        this.table = new Tabulator(this.$refs.tableEl, {
            ajaxURL: this.ajaxUrl,
            ajaxRequestFunc: function(url, config, params) {
                const body = {
                    _token: csrfToken,
                    page: params.page || 1,
                    size: params.size || self.pageSize,
                    sort: params.sort || [],
                    filter: params.filter || [],
                    ...extraFilters,
                };

                if (self.searchQuery) {
                    body.search = { value: self.searchQuery };
                }

                return fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify(body),
                }).then(function(response) {
                    if (response.ok) {
                        return response.json();
                    }
                    throw new Error('Request failed: ' + response.status);
                });
            },
            pagination: true,
            paginationMode: 'remote',
            sortMode: 'remote',
            filterMode: 'remote',
            paginationSize: this.pageSize,
            paginationSizeSelector: [10, 25, 50, 100],
            columns: this.columns,
            initialSort: this.initialSort,
            layout: 'fitDataStretch',
            placeholder: 'Tidak ada data.',
            headerVisible: true,
        });

        window.tabulator = this.table;

        this.table.on('rowClick', function(e, row) {
            if (self.rowClickUrl) {
                const url = self.rowClickUrl.replace('__ID__', row.getData().id);
                window.location.href = url;
            }
        });
    },

    refresh() {
        if (this.table) {
            this.table.setData();
        }
    },

    search(query) {
        this.searchQuery = query;
        if (this.table) {
            this.table.setPage(1);
        }
    },

    destroy() {
        if (this.table) {
            this.table.destroy();
            this.table = null;
        }
    },
}));

Alpine.start();
