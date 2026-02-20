<!DOCTYPE html>
<html>
<head>
    <title>Employee Company Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">

    <div>

        <h2 class="text-2xl font-bold mb-6 text-gray-700">
            Employee List
        </h2>

        <div >
            <table class="min-w-full border border-gray-200">

                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="py-3 px-4 border">ID</th>
                        <th class='py-3 px-4 border'>Emp No</th>
                        <th class="py-3 px-4 border">Employee Name</th>
                        <th class="py-3 px-4 border">Branch</th>
                        <th class="py-3 px-4 border">Designation</th>
                        <th class="py-3 px-4 border">Department</th>
                        <th class="py-3 px-4 border">Mail ID</th>
                        <th class="py-3 px-4 border">Contact</th>
                        <th class="py-3 px-4 border">Image</th>
                        <th class="py-3 px-4 border">device ID</th>
                        <th class="py-3 px-4 border">Version No</th>
                        
                        
                    </tr>
                </thead>

                <tbody class="text-gray-700">

                    @foreach($data as $row)
                    <tr class="hover:bg-gray-100 transition">

                        <td class="py-2 px-4 border">{{ $row->id }}</td>

                        <td class="py-2 px-4 border">{{ $row->emp_no}}</td>

                        <td class="py-2 px-4 border">{{ $row->name ?? 'No Name' }}</td>

                        <td class="py-2 px-4 border">{{ $row->branch_name ?? 'No Branch' }}</td>

                        <td class="py-2 px-4 border">{{ $row->designation_name ?? 'No Designation' }}</td>

                        <td class="py-2 px-4 border">{{ $row->department_name ?? 'No Department' }}</td>

                        <td class="py-2 px-4 border">{{ $row->email ?? 'No Email' }}</td>

                        <td class="py-2 px-4 border">{{ $row->contact ?? 'No Contact'}}</td>



                        <td class="py-2 px-4 border">
                            @if($row->image)
                                <img src="{{ asset('storage/'.$row->image) }}" 
                                     class="h-12 w-12 rounded-full object-cover">
                            @else
                                No Image
                            @endif
                        </td>

                <td class='py-2 px-4 border'>{{ $row->mobile_device_id ?? 'No Device' }}</td>
                <td class='py-2 px-4 border'>{{ $row->mobile_version ?? 'No Version' }}</td>

                    </tr>
                    @endforeach

                </tbody>

            </table>
        </div>

    </div>

</body>
</html>