<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            📜 Histórico de Movimentações
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="p-6 bg-gray-50 border-b border-gray-100">
                    <p class="text-sm text-gray-600 italic font-medium">Registro completo de todas as entradas e saídas do estoque.</p>
                </div>
                
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Data</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Produto</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase text-center">Tipo</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase text-center">Qtd</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Motivo</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($movements as $movement)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $movement->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-gray-900">{{ $movement->product->name }}</div>
                                <div class="text-xs text-gray-500 font-mono">{{ $movement->product->sku }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($movement->type == 'entrada')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-black rounded-full bg-green-100 text-green-800 uppercase">
                                        Entrada
                                    </span>
                                @else
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-black rounded-full bg-red-100 text-red-800 uppercase">
                                        Saída
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center font-black {{ $movement->quantity > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $movement->quantity > 0 ? '+' : '' }}{{ $movement->quantity }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 italic">
                                {{ $movement->reason ?? '—' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <div class="p-4">
                    {{ $movements->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>