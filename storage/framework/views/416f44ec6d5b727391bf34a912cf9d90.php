<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id' => null,
    'data' => [],
    'columns' => [],
    'sortable' => true,
    'selectable' => false,
    'searchable' => false,
    'responsive' => true,
    'pageSize' => 10,
    'class' => '',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'id' => null,
    'data' => [],
    'columns' => [],
    'sortable' => true,
    'selectable' => false,
    'searchable' => false,
    'responsive' => true,
    'pageSize' => 10,
    'class' => '',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $tableId = $id ?? 'table-' . uniqid();
    $tableClasses = 'w-full caption-bottom text-sm ' . $class;
?>

<div class="relative w-full overflow-auto" data-table-container>
    <table 
        id="<?php echo e($tableId); ?>"
        <?php echo e($attributes->merge(['class' => $tableClasses])); ?>

        data-table-options="<?php echo e(json_encode([
            'sortable' => $sortable,
            'selectable' => $selectable,
            'searchable' => $searchable,
            'responsive' => $responsive,
            'pageSize' => $pageSize,
            'data' => $data
        ])); ?>"
    >
        <?php if(isset($header) || !empty($columns)): ?>
            <thead class="[&_tr]:border-b">
                <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                    <?php if(isset($header)): ?>
                        <?php echo e($header); ?>

                    <?php else: ?>
                        <?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th 
                                class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0"
                                <?php if(isset($column['key'])): ?> data-column="<?php echo e($column['key']); ?>" <?php endif; ?>
                                <?php if(isset($column['sortable']) && !$column['sortable']): ?> data-no-sort <?php endif; ?>
                            >
                                <?php echo e($column['label'] ?? $column['key'] ?? ''); ?>

                            </th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </tr>
            </thead>
        <?php endif; ?>

        <tbody class="[&_tr:last-child]:border-0">
            <?php if(isset($body)): ?>
                <?php echo e($body); ?>

            <?php elseif(!empty($data)): ?>
                <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted" data-row-index="<?php echo e($index); ?>">
                        <?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0">
                                <?php if(isset($column['render'])): ?>
                                    <?php echo $column['render']($row[$column['key']] ?? '', $row); ?>

                                <?php else: ?>
                                    <?php echo e($row[$column['key']] ?? ''); ?>

                                <?php endif; ?>
                            </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <?php echo e($slot); ?>

            <?php endif; ?>
        </tbody>

        <?php if(isset($footer)): ?>
            <tfoot>
                <?php echo e($footer); ?>

            </tfoot>
        <?php endif; ?>
    </table>
</div>

<?php $__env->startPush('scripts'); ?>
<script type="module">
    import { Table } from '/resources/js/components/ui/table.js';
    
    document.addEventListener('DOMContentLoaded', function() {
        const tableElement = document.getElementById('<?php echo e($tableId); ?>');
        if (tableElement) {
            const options = JSON.parse(tableElement.getAttribute('data-table-options') || '{}');
            new Table(tableElement, options);
        }
    });
</script>
<?php $__env->stopPush(); ?><?php /**PATH C:\Users\Destiny\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/components/ui/table.blade.php ENDPATH**/ ?>