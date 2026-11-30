$(document).ready(function () {
    if ($('#booksTable').length) {
        $('#booksTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: $('#booksTable').data('url'),
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'book_code', name: 'book_code' },
                { data: 'book_name', name: 'book_name' },
                { data: 'guru_name', name: 'guru.name' },
                { data: 'category_name', name: 'category.category_name' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    }
        
    if ($('#magazinesTable').length) {
        $('#magazinesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: $('#magazinesTable').data('url'),
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'year_name', name: 'year.year' },
                { data: 'month_name', name: 'month.month_name' },
                { data: 'magazine_name', name: 'magazine_name' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    }
    
    if ($('#blogsTable').length) {
        $('#blogsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: $('#blogsTable').data('url'),
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'type', name: 'type' },
                { data: 'title', name: 'title' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    }

    if ($('#categoriesTable').length) {
        const table = $('#categoriesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: $('#categoriesTable').data('url'),
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'category_name', name: 'category_name' },
                { data: 'category_type', name: 'category_type' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    }
    
    if ($('#gurusTable').length) {
        const table = $('#gurusTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: $('#gurusTable').data('url'),
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    }
    
    if ($('#audiosTable').length) {
        const table = $('#audiosTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: $('#audiosTable').data('url'),
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'title', name: 'title' },
                { data: 'link', name: 'link' },
                { data: 'guru_name', name: 'guru.name' },
                { data: 'category_name', name: 'category.category_name' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    }
        
    if ($('#videosTable').length) {
        const table = $('#videosTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: $('#videosTable').data('url'),
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'title', name: 'title' },
                { data: 'link', name: 'link' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    }

    if ($('#inquiriesTable').length) {
        $('#inquiriesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: $('#inquiriesTable').data('url'),
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'message', name: 'message' },
            { data: 'created_at', name: 'created_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
        });
    }
    
    $(document).on('change', '.redirect-url', function () {
        let url = $(this).data('url');
        if (url) {
            window.location.href = url;
        }
    });

});