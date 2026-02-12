<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800">📦 Gerenciamento de Estoque</h2>
            <a href="{{ route('products.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition">
                + Novo Produto 
            </a>
            <a href="{{ route('products.pdf') }}" target="_blank" class="bg-gray-800 hover:bg-black text-white px-4 py-2 rounded-lg text-sm font-bold transition">
                📄 Exportar PDF
            </a>
            
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl rounded-2xl">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase italic">SKU</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Nome</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Qtd</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($products as $product)
                            <tr>
                                <td class="px-6 py-4 font-mono text-sm">{{ $product->sku }}</td>
                               <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-900">
                                    {{ $product->name }}
                                </div>

                                <div class="text-xs text-gray-500">
                                    {{ $product->category->name ?? 'Sem Categoria' }}
                                </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-black {{ $product->quantity < 5 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                        {{ $product->quantity }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button onclick="openModal('{{ $product->id }}', '{{ $product->name }}')" class="text-emerald-600 hover:text-emerald-900 font-bold mr-4">
                                        Movimentar
                                    </button>
                                    <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 hover:text-indigo-900 mr-4">Editar</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Excluir produto?')">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="stockModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-gray-900 bg-opacity-60 flex items-center justify-center">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 mx-4">
            <h3 class="text-xl font-black text-gray-800 mb-6" id="modalTitle">Movimentar Estoque</h3>
            
            <form id="moveForm" method="POST">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Tipo de Operação</label>
                        <select name="type" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-indigo-500">
                            <option value="entrada">Entrada (+)</option>
                            <option value="saida">Saída (-)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Quantidade</label>
                        <input type="number" name="quantity" required min="1" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Motivo / Observação</label>
                        <input type="text" name="reason" placeholder="Ex: Reposição de estoque" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-indigo-500">
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-4">
                    <button type="button" onclick="closeModal()" class="text-gray-500 font-bold px-4 py-2 hover:bg-gray-100 rounded-lg transition">Cancelar</button>
                    <button type="submit" class="bg-indigo-600 text-white px-8 py-2 rounded-xl font-black shadow-lg hover:bg-indigo-700 transition">Confirmar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id, name) {
            document.getElementById('modalTitle').innerText = 'Movimentar: ' + name;
            
            // Monta a URL dinamicamente substituindo o ID
            let url = "{{ route('products.move', ':id') }}";
            url = url.replace(':id', id);
            
            document.getElementById('moveForm').action = url;
            document.getElementById('stockModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('stockModal').classList.add('hidden');
        }
    </script>
</x-app-layout>