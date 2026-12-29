// Show database values as plain text, not HTML
var text = DataTable.render.text();

new DataTable('#empTable', {
    processing: true,
    serverSide: true,
    ajax: {
        url: 'ajaxfile.php',
        type: 'POST'
    },
    columns: [
        { data: 'emp_name', render: text },
        { data: 'email', render: text },
        { data: 'gender', render: text },
        { data: 'salary', render: text },
        { data: 'city', render: text }
    ]
});
