		<!-- ADDITIONAL WORK -->
		<section class="w-full bg-slate-900 py-48 px-6 lg:px-12 2xl:px-24 section-fade-mask" data-motion-section>
			<div class="mx-auto max-full space-y-10" data-motion-item>
				<div class="space-y-2">
					<p class="text-sm uppercase tracking-[0.22em] text-slate-300/80">They take forever so I'm listing them</p>
					<h2 class="text-3xl sm:text-4xl font-semibold tracking-tight text-slate-100">Additional case studies</h2>
				</div>

				<div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
					<?php
					$older_case_studies = [
						[
							'title' => 'Pres Start: A Design System Starter',
							'link'  => 'https://jacknycz.me/work/pres-start-a-design-system-starter-thingy/',
							'image' => 'ui/pres.png',
						],
						[
							'title' => 'NAPA Online: Flexible E-Commerce Design System',
							'link'  => 'https://jacknycz.me/work/napa-online/',
							'image' => 'ui/bg-galaxy-2.jpg',
						],
						[
							'title' => 'Autosigma: Design in the Browser',
							'link'  => 'https://jacknycz.me/work/autosigma/',
							'image' => 'ui/bg-sunset.jpg',
						],
					];

					foreach ( $older_case_studies as $study ) :
						?>
						<a
							href="<?php echo esc_url( $study['link'] ); ?>"
							class="group block overflow-hidden border border-slate-800 bg-slate-950 shadow-xl transition duration-200 hover:border-[#00cff5]"
						>
							<div class="relative aspect-[4/3] overflow-hidden bg-slate-800">
								<img
									src="<?php echo esc_url( get_template_directory_uri() . '/' . $study['image'] ); ?>"
									alt="<?php echo esc_attr( $study['title'] ); ?>"
									class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
								/>
							</div>
							<div class="p-5 space-y-2">
								<p class="text-xs uppercase tracking-[0.18em] text-slate-300/80">Case study</p>
								<h3 class="text-lg font-semibold text-slate-100 leading-snug">
									<?php echo esc_html( $study['title'] ); ?>
								</h3>
								<span class="inline-flex items-center text-sm font-medium text-slate-200 group-hover:text-slate-100">
									View case study
									<svg xmlns="http://www.w3.org/2000/svg" class="ml-2 h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
										<path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
									</svg>
								</span>
							</div>
						</a>
						<?php
					endforeach;
					?>
				</div>
			</div>
		</section>

		<style>
			.section-fade-mask {
				position: relative;
				-webkit-mask-image: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,.7) 25%, rgba(0,0,0,.7) 75%, transparent 100%);
				mask-image: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,.7) 25%, rgba(0,0,0,.7) 75%, transparent 100%);
			}
		</style>

