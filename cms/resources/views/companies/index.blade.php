<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Companies</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Companies</h1>
            <a href="{{ route('companies.create') }}" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">Create New Company</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-md rounded my-6 overflow-x-auto">
            <table id="companiesTable" class="min-w-full table-auto">
                <thead>
                    <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">ID</th>
                        <th class="py-3 px-6 text-left">Name</th>
                        <th class="py-3 px-6 text-left">City</th>
                        <th class="py-3 px-6 text-left">Tags</th>
                        <th class="py-3 px-6 text-left">Website</th>
                        <th class="py-3 px-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm font-light">
                    @foreach($companies as $company)
                        <tr class="border-b border-gray-200 hover:bg-gray-100">
                            <td class="py-3 px-6 text-left whitespace-nowrap">{{ $company->id }}</td>
                            <td class="py-3 px-6 text-left font-medium">{{ $company->companyName }}</td>
                            <td class="py-3 px-6 text-left">{{ $company->city }}</td>
                            <td class="py-3 px-6 text-left">
                                @if($company->tags)
                                    @foreach(explode(',', $company->tags) as $tag)
                                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded mr-1 mb-1">{{ trim($tag) }}</span>
                                    @endforeach
                                @endif
                            </td>
                            <td class="py-3 px-6 text-left">
                                @if($company->website)
                                    <a href="{{ $company->website }}" target="_blank" class="text-blue-500 hover:underline">Link</a>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-center">
                                <a href="{{ route('companies.edit', $company) }}" class="bg-blue-500 text-white py-1 px-3 rounded hover:bg-blue-600">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            // Initialize DataTables with individual column filtering
            var table = $('#companiesTable').DataTable({
                pageLength: 25,
                order: [[0, 'asc']],
                initComplete: function () {
                    // Add filter inputs to each column
                    this.api().columns().every(function (index) {
                        var column = this;
                        var title = $(column.header()).text();
                        
                        // Skip Actions column
                        if (title === 'Actions') {
                            return;
                        }
                        
                        // Create input element
                        var input = $('<input type="text" placeholder="Filter ' + title + '" class="w-full px-2 py-1 text-xs border rounded" />')
                            .appendTo($(column.header()))
                            .on('keyup change', function () {
                                if (column.search() !== this.value) {
                                    column.search(this.value).draw();
                                }
                            })
                            .on('click', function(e) {
                                e.stopPropagation();
                            });
                    });
                }
            });
        });
    </script>
</body>
</html>
