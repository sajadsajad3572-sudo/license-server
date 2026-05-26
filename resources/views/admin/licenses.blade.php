<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>License Panel</title>

    <style>

        body{
            font-family:Arial;
            background:#111;
            color:white;
            padding:30px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        th,td{
            border:1px solid #333;
            padding:12px;
            text-align:center;
        }

        button{
            padding:8px 15px;
            border:none;
            cursor:pointer;
        }

        .generate{
            background:green;
            color:white;
        }

        .disable{
            background:orange;
            color:white;
        }

        .delete{
            background:red;
            color:white;
        }

    </style>

</head>
<body>

    <h1>License Server Panel</h1>

    <form action="/admin/licenses/generate" method="POST">

        @csrf

        <button class="generate">
            Generate License
        </button>

    </form>

    <table>

        <tr>
            <th>ID</th>
            <th>License Key</th>
            <th>Expired At</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        @foreach($licenses as $license)

        <tr>

            <td>{{ $license->id }}</td>

            <td>{{ $license->license_key }}</td>
<td>
    {{ $license->expired_at }}
</td>
            <td>

                @if($license->status)
                    Active
                @else
                    Disabled
                @endif

            </td>

            <td>

                <form
                    action="/admin/licenses/disable/{{ $license->id }}"
                    method="POST"
                    style="display:inline;"
                >

                    @csrf

                    <button class="disable">
                        Disable
                    </button>

                </form>

                <form
                    action="/admin/licenses/delete/{{ $license->id }}"
                    method="POST"
                    style="display:inline;"
                >

                    @csrf
                    @method('DELETE')

                    <button class="delete">
                        Delete
                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </table>

</body>
</html>
