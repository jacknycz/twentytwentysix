<section class="hero hero-fade-mask" data-motion-section data-motion-fade-only="true">
			<div
				class="hero-fade-in relative flex flex-col items-center justify-center bg-gray-900 overflow-hidden"
				data-motion-item
			>
				<div class="absolute left-1/2 top-1/2 -translate-y-1/2 z-20 flex w-[1080px] max-w-[90vw] -translate-x-1/2 justify-between px-8 pointer-events-none">
					<button
						type="button"
						class="pointer-events-auto neo-btn w-10 h-10 flex items-center justify-center 
						border-none rounded-full bg-white/20 transition-all duration-200 ease-in-out"
						data-hero-prev
					>
						<i
							class="ph-duotone ph-caret-left text-purple-200/70 hover:text-purple-500 text-3xl
							transition-all duration-200 ease-in-out
							text-shadow-sm text-shadow-purple-500/70
							hover:text-shadow-purple-500"
						></i>
					</button>
					<button
						type="button"
						class="pointer-events-auto neo-btn w-10 h-10 flex items-center justify-center 
						border-none rounded-full bg-white/20 transition-all duration-200 ease-in-out"
						data-hero-next
					>
						<i
							class="ph-duotone ph-caret-right text-purple-200/70 hover:text-purple-500 text-3xl
							transition-all duration-200 ease-in-out
							text-shadow-sm text-shadow-purple-500/70
							hover:text-shadow-purple-500"
						></i>
					</button>
				</div>

				<!-- Slider area: full width, min-h-screen; slides are stacked and cross-fade -->
				<div class="relative w-full min-h-screen lg:min-h-[70vh]">
					<!-- Slide 1 -->
					<div
						class="absolute bg-blend-multiply inset-0 w-full min-h-screen lg:min-h-[70vh] flex items-center justify-center bg-cover bg-center bg-no-repeat transition-opacity duration-1000 ease-in-out opacity-100"
						style="
							background-color:rgb(124, 111, 35);
							background-image: url('<?php echo esc_url( get_template_directory_uri() . '/ui/bg-planet.jpg' ); ?>');
							background-size: cover;
							background-position: center;
							background-blend-mode: multiply;
						"
						data-hero-slide="0"
					>
						<div
							class="relative mx-auto flex w-[1068px] items-center justify-center 
							lg:pt-[137px] lg:pr-[42px] lg:pl-[58px] lg:pb-[137px]"
						>
							<div
								class="pointer-events-none absolute inset-0 hidden lg:block"
								style="
									background-image: url('<?php echo esc_url( get_template_directory_uri() . '/ui/astronaut.png' ); ?>');
									background-repeat: no-repeat;
									background-size: cover;
									background-position: top;
								"
							></div>

							<div class="relative w-full h-auto flex items-center justify-center">
								<!-- Unmasked video on small/medium screens -->
								<video
									src="<?php echo esc_url( get_template_directory_uri() . '/ui/slide-1.mp4' ); ?>"
									class="block w-full h-full object-cover lg:hidden"
									autoplay
									loop
									muted
									playsinline
								></video>

								<!-- Masked video on lg and up -->
								<video
									src="<?php echo esc_url( get_template_directory_uri() . '/ui/slide-1.mp4' ); ?>"
									class="hidden w-full h-full object-cover lg:block"
									autoplay
									loop
									muted
									playsinline
									style="
										-webkit-mask-image: url('<?php echo esc_url( get_template_directory_uri() . '/ui/astronaut-mask.svg' ); ?>');
										mask-image: url('<?php echo esc_url( get_template_directory_uri() . '/ui/astronaut-mask.svg' ); ?>');
										-webkit-mask-repeat: no-repeat;
										mask-repeat: no-repeat;
										-webkit-mask-size: contain;
										mask-size: contain;
										-webkit-mask-position: center;
										mask-position: center;
									"
								></video>
								<img
									src="<?php echo esc_url( get_template_directory_uri() . '/ui/galaxy-text.svg' ); ?>"
									alt="Galaxy text logo"
									class="absolute mix-blend-hard-light left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 max-w-[96vw] lg:max-w-full h-auto pointer-events-none mix-blend-hard-light"
								/>
							</div>
						</div>
					</div>

					<!-- Slide 2 -->
					<div
						class="absolute bg-slate-950 inset-0 w-full min-h-screen lg:min-h-[70vh] flex items-center justify-center bg-cover bg-center bg-no-repeat transition-opacity duration-700 ease-in-out opacity-0 pointer-events-none"
						style="
							background-image: url('<?php echo esc_url( get_template_directory_uri() . '/ui/bg-galaxy-2.jpg' ); ?>');
							background-blend-mode: hard-light;
						"
						data-hero-slide="1"
					>
						<div
							class="relative mx-auto flex w-[1068px] items-center justify-center 
							lg:pt-[137px] lg:pr-[42px] lg:pl-[58px] lg:pb-[137px]"
						>
							<div
								class="pointer-events-none absolute inset-0 hidden lg:block"
								style="
									background-image: url('<?php echo esc_url( get_template_directory_uri() . '/ui/astronaut.png' ); ?>');
									background-repeat: no-repeat;
									background-size: cover;
									background-position: top;
									mix-blend-mode: hard-light;
								"
							></div>

							<div class="relative w-full h-auto flex items-center justify-center">
								<!-- Unmasked video on small/medium screens -->
								<video
									src="<?php echo esc_url( get_template_directory_uri() . '/ui/slide-2.mp4' ); ?>"
									class="block w-full h-full object-cover lg:hidden"
									autoplay
									loop
									muted
									playsinline
								></video>

								<!-- Masked video on lg and up -->
								<video
									src="<?php echo esc_url( get_template_directory_uri() . '/ui/slide-2.mp4' ); ?>"
									class="hidden w-full h-full object-cover lg:block"
									autoplay
									loop
									muted
									playsinline
									style="
										-webkit-mask-image: url('<?php echo esc_url( get_template_directory_uri() . '/ui/astronaut-mask.svg' ); ?>');
										mask-image: url('<?php echo esc_url( get_template_directory_uri() . '/ui/astronaut-mask.svg' ); ?>');
										-webkit-mask-repeat: no-repeat;
										mask-repeat: no-repeat;
										-webkit-mask-size: contain;
										mask-size: contain;
										-webkit-mask-position: center;
										mask-position: center;
									"
								></video>
								<img
									src="<?php echo esc_url( get_template_directory_uri() . '/ui/galaxy-text.svg' ); ?>"
									alt="Galaxy text logo"
									class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 max-w-[96vw] lg:max-w-full h-auto pointer-events-none mix-blend-color-dodge"
								/>
							</div>
						</div>
					</div>

					<!-- Slide 3 -->
					<div
						class="absolute bg-slate-900 bg-blend-soft-light inset-0 w-full min-h-screen lg:min-h-[70vh] flex items-center justify-center bg-cover bg-center bg-no-repeat transition-opacity duration-700 ease-in-out opacity-0 pointer-events-none"
						style="
							background-image: url('<?php echo esc_url( get_template_directory_uri() . '/ui/bg-sunset.jpg' ); ?>');
						"
						data-hero-slide="2"
					>
						<div
							class="relative mx-auto flex w-[1068px] items-center justify-center 
							lg:pt-[137px] lg:pr-[42px] lg:pl-[58px] lg:pb-[137px]"
						>
							<div
								class="pointer-events-none absolute inset-0 hidden lg:block mix-blend-soft-light"
								style="
									background-image: url('<?php echo esc_url( get_template_directory_uri() . '/ui/astronaut.png' ); ?>');
									background-repeat: no-repeat;
									background-size: cover;
									background-position: top;
									mix-blend-mode: soft-light;
								"
							></div>

							<div class="relative w-full h-auto flex items-center justify-center">
								<!-- Unmasked video on small/medium screens -->
								<video
									src="<?php echo esc_url( get_template_directory_uri() . '/ui/slide-3.mp4' ); ?>"
									class="block w-full h-full object-cover lg:hidden"
									autoplay
									loop
									muted
									playsinline
								></video>

								<!-- Masked video on lg and up -->
								<video
									src="<?php echo esc_url( get_template_directory_uri() . '/ui/slide-3.mp4' ); ?>"
									class="hidden w-full h-full object-cover lg:block mix-blend-soft-light"
									autoplay
									loop
									muted
									playsinline
									style="
										-webkit-mask-image: url('<?php echo esc_url( get_template_directory_uri() . '/ui/astronaut-mask.svg' ); ?>');
										mask-image: url('<?php echo esc_url( get_template_directory_uri() . '/ui/astronaut-mask.svg' ); ?>');
										-webkit-mask-repeat: no-repeat;
										mask-repeat: no-repeat;
										-webkit-mask-size: contain;
										mask-size: contain;
										-webkit-mask-position: center;
										mask-position: center;
									"
								></video>
								<img
									src="<?php echo esc_url( get_template_directory_uri() . '/ui/galaxy-text.svg' ); ?>"
									alt="Galaxy text logo"
									class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 max-w-[96vw] lg:max-w-full h-auto pointer-events-none mix-blend-color-dodge"
								/>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

<style>
	.hero-fade-mask {
		position: relative;
		-webkit-mask-image: linear-gradient(to bottom, #000 80%, transparent 100%);
		mask-image: linear-gradient(to bottom, #000 80%, transparent 100%);
	}
</style>

