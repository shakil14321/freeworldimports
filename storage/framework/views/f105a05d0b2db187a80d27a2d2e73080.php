<?php $__env->startSection('title', '|About'); ?>
<?php $__env->startSection('content'); ?>
    <main class="main single-page">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="<?php echo e(route('frontMain')); ?>">Main</a>
                    <span>About us</span>
                </div>
            </div>
        </div>
        <?php
            $aboutHero = $aboutOne->first();
            $aboutHeroImage = 'images/about/WhatsAppImage2022-06-15at4.45.11PM.jpeg';

            if ($aboutHero && filled($aboutHero->image)) {
                $aboutHeroPath = public_path('images/about/' . ltrim($aboutHero->image, '/'));

                if (file_exists($aboutHeroPath)) {
                    $aboutHeroImage = 'images/about/' . ltrim($aboutHero->image, '/');
                }
            }
        ?>
        <?php if($aboutHero): ?>
            <section class="section-padding">
                <div class="container pt-25">
                    <div class="row">
                        <div class="col-lg-6 align-self-center mb-lg-0 mb-4">
                            <h6 class="mt-0 mb-15 text-uppercase font-sm text-brand wow fadeIn animated">Our Company</h6>
                            <h1 class="font-heading mb-40">
                                <?php echo e($aboutHero->title); ?>

                            </h1>
                            <div><?php echo $aboutHero->description; ?></div>
                            
                            
                                    

                            
                        </div>
                        <div class="col-lg-6">
                            <img src="<?php echo e(asset($aboutHeroImage)); ?>" alt="<?php echo e($aboutHero->title); ?>">
                                    <style>
                                        #open-btn {
                                            border: none;
                                            font-size: 18px;
                                            font-weight: 500;
                                            cursor: pointer;
                                            text-decoration: underline;
                                            padding: 0;
                                            transition: all 0.3s ease;
                                            font-weight: bold;
                                            color: #72AFD2;
                                            background: transparent;
                                            display: inline-block;
                                            padding-bottom: 10px;
                                        }
                                
                                
                                
                                        #v-modal {
                                            border: none;
                                            border-radius: 20px;
                                            padding: 0;
                                            max-width: 90vw;
                                            max-height: 90vh;
                                            background: #1a1a2e;
                                            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
                                            overflow: hidden;
                                        }
                                
                                        #v-modal::backdrop {
                                            background: rgba(0, 0, 0, 0.85);
                                            backdrop-filter: blur(8px);
                                        }
                                
                                        .modal-header {
                                            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                                            padding: 20px 30px;
                                            display: flex;
                                            justify-content: space-between;
                                            align-items: center;
                                        }
                                
                                        .modal-header h1 {
                                            color: white;
                                            font-size: 24px;
                                            font-weight: 600;
                                        }
                                
                                        #close-btn {
                                            background: rgba(255, 255, 255, 0.2);
                                            border: none;
                                            color: white;
                                            width: 40px;
                                            height: 40px;
                                            border-radius: 50%;
                                            cursor: pointer;
                                            font-size: 24px;
                                            display: flex;
                                            align-items: center;
                                            justify-content: center;
                                            transition: all 0.3s ease;
                                        }
                                
                                        #close-btn:hover {
                                            background: rgba(255, 255, 255, 0.3);
                                            transform: rotate(90deg);
                                        }
                                
                                        .video-container {
                                            position: relative;
                                            width: 100%;
                                            background: #000;
                                        }
                                
                                        #video-player {
                                            width: 100%;
                                            height: auto;
                                            display: block;
                                            max-height: 70vh;
                                        }
                                        
                                        .video-container2 {
                                            position: relative;
                                            width: 100%;
                                            background: #000;
                                        }
                                
                                        #video-player2 {
                                            width: 100%;
                                            height: auto;
                                            display: block;
                                            max-height: 70vh;
                                        }
        
        
                                    </style>
                                    
                                    <div style="padding-left: 40px">
                                <button id="open-btn">
                                        FREEWORLDIMPORTS VIDEO PRESENTATION
                                    </button>
                                <div class="video-container2">
                                    <video id="video-player2" controls>
                                        <source src="https://freeworldimports.com/videos/www.freeworldimports.com.mp4" type="video/mp4">
                                        FREEWORLDIMPORTS VIDEO PRESENTATION
                                    </video>
                                </div>
                                    <dialog id="v-modal">
                                        <div class="modal-header">
                                            <h1>FreeworldImports Presentation</h1>
                                            <button id="close-btn">×</button>
                                        </div>
                                        
                                        <div class="video-container">
                                            <video id="video-player" controls>
                                                <source src="https://freeworldimports.com/videos/www.freeworldimports.com.mp4" type="video/mp4">
                                                FREEWORLDIMPORTS VIDEO PRESENTATION
                                            </video>
                                        </div>
                                    </dialog>
                                    <script>
                                        const button = document.getElementById('open-btn');
                                        const dialog = document.getElementById('v-modal');
                                        const closeBtn = document.getElementById('close-btn');
                                        const video = document.getElementById('video-player');
                                        
                                        button.addEventListener('click', () => {
                                            dialog.showModal();
                                            video.play(); // Auto play when modal opens
                                        });
                                        
                                        closeBtn.addEventListener('click', () => {
                                            dialog.close();
                                        });
                                        
                                        dialog.addEventListener('click', (e) => {
                                            if (e.target === dialog) {
                                                dialog.close();
                                            }
                                        });
                                
                                        dialog.addEventListener('close', () => {
                                            video.pause();
                                        });
                                    </script>
                            
                            
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
        <section id="work" class="mt-40 pt-50 pb-50 section-border">
            <div class="container">
                <div class="row mb-10">
                    <div class="col-lg-12 col-md-12 text-center">
                        <h2 class=" text-grey-1 wow fadeIn animated">WHY ARE WE DIFFERENT?</h2>
                    </div>
                </div>
                <div class="row">
                    <?php $__currentLoopData = $aboutTwo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-4 text-center mb-md-0 mb-4">
                            <h4 class="mt-30 mb-15 wow fadeIn animated"><?php echo e($data->title); ?></h4>
                            <div class="text-grey-3 wow fadeIn animated"><?php echo $data->content; ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
        
        <section class="featured section-padding position-relative">
          <div class="container">
                <div class="row">
                    <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                            <div class="banner-features wow fadeIn animated hover-up">
                                <a href="<?php echo e($item->feature_url); ?>">
                                    <img src="<?php echo e(!empty($item->feature_image) ? '/images/Feature/' . $item->feature_image : '/images/no.jpg'); ?>"
                                        alt="" loading="lazy">
                                    <h4 class="bg-3"><?php echo e($item->feature_title); ?></h4>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    </main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front_end.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/pages/about.blade.php ENDPATH**/ ?>