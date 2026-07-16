const API = '../api/category/';

function loadCategories() {
    $.ajax({
        url: API + 'get.php',
        method: 'GET',
        dataType: 'json',
        success: function (res) {
            const $tbody = $('#categoryTable');
            $tbody.empty();

            if (!res.success || res.data.length === 0) {
                $tbody.append('<tr><td colspan="5" style="text-align:center; color:#999;">No category found</td></tr>');
                return;
            }

            $.each(res.data, function (index, cat) {
                $tbody.append(
                    '<tr>' +
                        '<td>' + (index + 1) + '</td>' +
                        '<td>' + cat.name + '</td>' +
                        '<td>' + (cat.description ?? '') + '</td>' +
                        '<td>' + cat.created_at + '</td>' +
                        '<td>' +
                            '<button class="btn btn-secondary btn-sm btn-edit" ' +
                                'data-id="' + cat.id + '" ' +
                                'data-name="' + cat.name + '" ' +
                                'data-description="' + (cat.description ?? '') + '">Edit</button>' +
                            '<button class="btn btn-danger btn-sm btn-delete" data-id="' + cat.id + '">Delete</button>' +
                        '</td>' +
                    '</tr>'
                );
            });
        }
    });
}

$('#btnAdd').on('click', function () {
    $('#categoryForm')[0].reset();
    $('#categoryId').val('');
    $('#modalTitle').text('Add Category');
    $('#modal').addClass('show');
});

$('#btnCancel').on('click', function () {
    $('#modal').removeClass('show');
});

$(document).on('click', '.btn-edit', function () {
    $('#categoryId').val($(this).data('id'));
    $('#name').val($(this).data('name'));
    $('#description').val($(this).data('description'));
    $('#modalTitle').text('Edit Category');
    $('#modal').addClass('show');
});

$(document).on('click', '.btn-delete', function () {
    if (!confirm('Delete this category?')) return;

    $.ajax({
        url: API + 'delete.php',
        method: 'POST',
        dataType: 'json',
        data: { id: $(this).data('id') },
        success: function (res) {
            alert(res.message);
            if (res.success) loadCategories();
        }
    });
});

$('#categoryForm').on('submit', function (e) {
    e.preventDefault();

    const id = $('#categoryId').val();
    const url = id ? API + 'update.php' : API + 'insert.php';

    $.ajax({
        url: url,
        method: 'POST',
        dataType: 'json',
        data: {
            id: id,
            name: $('#name').val(),
            description: $('#description').val()
        },
        success: function (res) {
            alert(res.message);
            if (res.success) {
                $('#modal').removeClass('show');
                loadCategories();
            }
        }
    });
});

$(document).ready(loadCategories);
