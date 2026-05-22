<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Yönetimi - SatışMeydanı Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">
    
    {{-- TEK SATIRDA SİDEBAR ÇAĞRILDI --}}
    @include('layouts.admin-sidebar')

    <div class="flex-1 flex flex-col overflow-y-auto">
        <main class="p-6">
            
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm font-bold">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm font-bold">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 border-t-4 border-t-red-500">
                <h3 class="font-bold text-xl border-b pb-2 mb-4">Sistemdeki Tüm Kullanıcılar</h3>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 text-sm uppercase">
                                <th class="py-3 px-4 border-b">ID</th>
                                <th class="py-3 px-4 border-b">Ad Soyad</th>
                                <th class="py-3 px-4 border-b">E-Posta</th>
                                <th class="py-3 px-4 border-b">Yetki</th>
                                <th class="py-3 px-4 border-b text-center">İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr class="hover:bg-gray-50 border-b">
                                    <td class="py-3 px-4 text-gray-500">#{{ $user->id }}</td>
                                    <td class="py-3 px-4 font-bold text-gray-800">{{ $user->name }}</td>
                                    <td class="py-3 px-4 text-gray-600">{{ $user->email }}</td>
                                    <td class="py-3 px-4">
                                        @if($user->is_admin == 1)
                                            <span class="bg-red-100 text-red-700 text-[10px] uppercase font-black px-2 py-1 rounded border border-red-200">Patron</span>
                                        @else
                                            <span class="bg-blue-100 text-blue-700 text-[10px] uppercase font-black px-2 py-1 rounded border border-blue-200">Üye</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            
                                            {{-- MAVİ TİK BUTONU --}}
                                            <form action="{{ route('admin.users.verify', $user->id) }}" method="POST" class="m-0">
                                                @csrf
                                                <button type="submit" class="text-xs {{ $user->is_verified ? 'bg-gray-500 hover:bg-gray-600' : 'bg-blue-500 hover:bg-blue-600' }} text-white font-bold py-1 px-3 rounded transition shadow-sm">
                                                    {{ $user->is_verified ? 'Tiki Kaldır' : '☑️ Tik Ver' }}
                                                </button>
                                            </form>

                                            {{-- SİL BUTONU --}}
                                            @if($user->id !== auth()->id())
                                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="m-0" onsubmit="return confirm('Bu kullanıcıyı sistemden tamamen silmek istediğine emin misin patron?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-xs bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-3 rounded transition shadow-sm">
                                                        Sil / Banla
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-gray-400 italic font-bold">Senin Hesabın</span>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</div>

</body>
</html>