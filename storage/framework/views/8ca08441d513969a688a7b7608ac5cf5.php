
<div class="flash-messages-container" style="display: none;">
    <?php if(session('success')): ?>
        <div 
            data-alert="true"
            data-variant="success"
            data-auto-hide-delay="4000"
        >
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>
    
    <?php if(session('error')): ?>
        <div 
            data-alert="true"
            data-variant="error"
            data-auto-hide-delay="6000"
        >
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>
    
    <?php if(session('warning')): ?>
        <div 
            data-alert="true"
            data-variant="warning"
            data-auto-hide-delay="5000"
        >
            <?php echo e(session('warning')); ?>

        </div>
    <?php endif; ?>
    
    <?php if(session('info')): ?>
        <div 
            data-alert="true"
            data-variant="info"
            data-auto-hide-delay="4000"
        >
            <?php echo e(session('info')); ?>

        </div>
    <?php endif; ?>
    
    
    <?php if($errors->any()): ?>
        <div 
            data-alert="true"
            data-variant="error"
            data-auto-hide-delay="8000"
        >
            Er zijn fouten opgetreden:
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo e($error); ?><?php if(!$loop->last): ?>, <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div><?php /**PATH C:\Users\Destiny\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/components/flash-messages.blade.php ENDPATH**/ ?>