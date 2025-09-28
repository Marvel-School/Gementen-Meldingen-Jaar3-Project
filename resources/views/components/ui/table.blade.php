@props([
    'id' => null,
    'data' => [],
    'columns' => [],
    'sortable' => true,
    'selectable' => false,
    'searchable' => false,
    'responsive' => true,
    'pageSize' => 10,
    'class' => '',
])

@php
    $tableId = $id ?? 'table-' . uniqid();
    $tableClasses = 'w-full caption-bottom text-sm ' . $class;
@endphp

<div class="relative w-full overflow-auto" data-table-container>
    <table 
        id="{{ $tableId }}"
        {{ $attributes->merge(['class' => $tableClasses]) }}
        data-table-options="{{ json_encode([
            'sortable' => $sortable,
            'selectable' => $selectable,
            'searchable' => $searchable,
            'responsive' => $responsive,
            'pageSize' => $pageSize,
            'data' => $data
        ]) }}"
    >
        @if(isset($header) || !empty($columns))
            <thead class="[&_tr]:border-b">
                <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                    @if(isset($header))
                        {{ $header }}
                    @else
                        @foreach($columns as $column)
                            <th 
                                class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0"
                                @if(isset($column['key'])) data-column="{{ $column['key'] }}" @endif
                                @if(isset($column['sortable']) && !$column['sortable']) data-no-sort @endif
                            >
                                {{ $column['label'] ?? $column['key'] ?? '' }}
                            </th>
                        @endforeach
                    @endif
                </tr>
            </thead>
        @endif

        <tbody class="[&_tr:last-child]:border-0">
            @if(isset($body))
                {{ $body }}
            @elseif(!empty($data))
                @foreach($data as $index => $row)
                    <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted" data-row-index="{{ $index }}">
                        @foreach($columns as $column)
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0">
                                @if(isset($column['render']))
                                    {!! $column['render']($row[$column['key']] ?? '', $row) !!}
                                @else
                                    {{ $row[$column['key']] ?? '' }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            @else
                {{ $slot }}
            @endif
        </tbody>

        @if(isset($footer))
            <tfoot>
                {{ $footer }}
            </tfoot>
        @endif
    </table>
</div>

@push('scripts')
<script type="module">
    import { Table } from '/resources/js/components/ui/table.js';
    
    document.addEventListener('DOMContentLoaded', function() {
        const tableElement = document.getElementById('{{ $tableId }}');
        if (tableElement) {
            const options = JSON.parse(tableElement.getAttribute('data-table-options') || '{}');
            new Table(tableElement, options);
        }
    });
</script>
@endpush