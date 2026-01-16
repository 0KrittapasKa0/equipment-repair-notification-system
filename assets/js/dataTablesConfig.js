if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDataTable);
} else {
    initDataTable();
}

function initDataTable() {
    const table = document.getElementById('reportingTable');
    if (!table) return;
    
    new DataTable(table, {
        language: {
            emptyTable: 'ไม่มีรายการให้แสดงผล',
            lengthMenu: 'แสดง _MENU_ รายการ',
            zeroRecords: 'พบไม่รายการ',
            search: 'ค้นหา',
            info: 'กำลังแสดงรายการ หน้า _PAGE_ จากทั้งหมด _PAGES_',
            infoEmpty: 'ไม่พบรายการ',
            infoFiltered: '(จาก _MAX_ รายการ)',
            paginate: {
                previous: 'ก่อนหน้า',
                next: 'ถัดไป'
            }
        },
        lengthMenu: [[5, 10, 30, 50, 100, -1], [5, 10, 30, 50, 100, 'ทั้งหมด']],
        columnDefs: [
            {
                targets: [0, 1, 2, 3, 4, 5],
                className: 'dt-head-center dt-body-center'
            }
        ],
        pageLength: 10,
        paging: true,
        ordering: true,
        searching: true
    });
}
