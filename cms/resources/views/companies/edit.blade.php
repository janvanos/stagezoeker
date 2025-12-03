<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Company: {{ $company->companyName }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Edit Company: {{ $company->companyName }}</h1>
            <a href="{{ route('companies.index') }}" class="text-blue-500 hover:underline">Back to List</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
            <form action="{{ route('companies.update', $company) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="companyName">Company Name</label>
                        <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="companyName" type="text" name="companyName" value="{{ old('companyName', $company->companyName) }}">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="city">City</label>
                        <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="city" type="text" name="city" value="{{ old('city', $company->city) }}">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Email</label>
                        <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="email" type="email" name="email" value="{{ old('email', $company->email) }}">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="website">Website</label>
                        <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="website" type="text" name="website" value="{{ old('website', $company->website) }}">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="phone">Phone</label>
                        <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="phone" type="text" name="phone" value="{{ old('phone', $company->phone) }}">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="tags">Tags</label>
                        <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="tags" name="tags[]" multiple="multiple">
                            @php
                                $existingTags = $company->tags ? array_map('trim', explode(',', $company->tags)) : [];
                                $allTags = ['Applied', 'Game', 'XR', 'Simulatie', 'Web', 'Software'];
                            @endphp
                            @foreach($allTags as $tag)
                                <option value="{{ $tag }}" {{ in_array($tag, $existingTags) ? 'selected' : '' }}>{{ $tag }}</option>
                            @endforeach
                            @foreach($existingTags as $tag)
                                @if(!in_array($tag, $allTags))
                                    <option value="{{ $tag }}" selected>{{ $tag }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="address">Address</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="address" type="text" name="address" value="{{ old('address', $company->address) }}">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Location (Click on map to set)</label>
                    <div id="map" style="height: 400px; width: 100%;" class="rounded border border-gray-300"></div>
                    <input type="hidden" id="lat" name="lat" value="{{ old('lat', $company->lat) }}">
                    <input type="hidden" id="lon" name="lon" value="{{ old('lon', $company->lon) }}">
                    <p class="text-sm text-gray-600 mt-2">Coordinates: <span id="coords">{{ $company->lat && $company->lon ? number_format($company->lat, 6) . ', ' . number_format($company->lon, 6) : 'Not set' }}</span></p>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="description">Description</label>
                    <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="description" name="description" rows="4">{{ old('description', $company->description) }}</textarea>
                </div>

                <div class="flex items-center justify-end">
                    <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                        Update Company
                    </button>
                </div>
            </form>
        </div>

        <h2 class="text-2xl font-bold mb-4">Students</h2>
        
        <div class="bg-gray-50 border border-gray-200 rounded px-8 pt-6 pb-8 mb-6">
            <h3 class="text-lg font-bold mb-4">Add New Student</h3>
            <form action="{{ route('companies.students.store', $company) }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="new_student_name">Name</label>
                        <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="new_student_name" type="text" name="name" value="{{ old('name') }}" placeholder="Student Name">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="new_student_year">Year</label>
                        <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="new_student_year" type="text" name="year" value="{{ old('year') }}" placeholder="Year">
                    </div>
                    <div class="flex items-end">
                         <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full" type="submit">
                            Add Student
                        </button>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="new_student_description">Description</label>
                    <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="new_student_description" name="description" rows="2" placeholder="Description">{{ old('description') }}</textarea>
                </div>
            </form>
        </div>

        @foreach($company->students as $student)
            <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
                <form action="{{ route('students.update', $student) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="student_name_{{ $student->id }}">Name</label>
                            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="student_name_{{ $student->id }}" type="text" name="name" value="{{ old('name', $student->name) }}">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="student_year_{{ $student->id }}">Year</label>
                            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="student_year_{{ $student->id }}" type="text" name="year" value="{{ old('year', $student->year) }}">
                        </div>
                        <div class="flex items-end">
                             <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full" type="submit">
                                Update Student
                            </button>
                        </div>
                    </div>
                    
                    <div class="mb-2">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="student_description_{{ $student->id }}">Description</label>
                        <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="student_description_{{ $student->id }}" name="description" rows="2">{{ old('description', $student->description) }}</textarea>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
    <script>
        // Initialize Select2 for tags with tagging support
        $(document).ready(function() {
            $('#tags').select2({
                tags: true,
                tokenSeparators: [','],
                placeholder: 'Select or type tags',
                allowClear: true
            });
        });
    </script>
    <script>
        // Get existing coordinates or default to Netherlands
        const existingLat = {{ $company->lat ?? 52.1326 }};
        const existingLon = {{ $company->lon ?? 5.2913 }};
        const hasCoords = {{ $company->lat && $company->lon ? 'true' : 'false' }};
        
        // Initialize map
        const map = L.map('map').setView([existingLat, existingLon], hasCoords ? 13 : 7);
        
        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        
        let marker = null;
        
        // Add existing marker if coordinates exist
        if (hasCoords) {
            marker = L.marker([existingLat, existingLon], {draggable: true}).addTo(map);
            
            // Handle marker drag
            marker.on('dragend', function(e) {
                const lat = e.target.getLatLng().lat;
                const lon = e.target.getLatLng().lng;
                updateCoordinates(lat, lon);
            });
        }
        
        // Handle map clicks
        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lon = e.latlng.lng;
            updateCoordinates(lat, lon);
            
            // Remove old marker if exists
            if (marker) {
                map.removeLayer(marker);
            }
            
            // Add new draggable marker
            marker = L.marker([lat, lon], {draggable: true}).addTo(map);
            
            // Handle marker drag
            marker.on('dragend', function(e) {
                const lat = e.target.getLatLng().lat;
                const lon = e.target.getLatLng().lng;
                updateCoordinates(lat, lon);
            });
        });
        
        function updateCoordinates(lat, lon) {
            // Update hidden inputs
            document.getElementById('lat').value = lat;
            document.getElementById('lon').value = lon;
            document.getElementById('coords').textContent = `${lat.toFixed(6)}, ${lon.toFixed(6)}`;
            
            // Reverse geocode to get address
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`)
                .then(response => response.json())
                .then(data => {
                    if (data.display_name) {
                        document.getElementById('address').value = data.display_name;
                    }
                })
                .catch(err => console.log('Geocoding error:', err));
        }
    </script>
</body>
</html>
