<!-- NODAL SECTION -->
 <div class="flex mt-48 w-full items-center justify-center" data-motion-section>
	<h2 class="text-3xl sm:text-4xl lg:text-5xl font-light tracking-tight text-slate-400">
		My projects
	</h2>
</div>
	
<section class="w-full py-24 pb-32 px-6 lg:px-12 2xl:px-24" data-motion-section>

			<div class="mx-auto flex max-w-6xl flex-col gap-10 lg:grid lg:grid-cols-5 lg:items-center" data-motion-item>
				<!-- Left: 3/5 video -->
				<div class="lg:col-span-3">
					<div class="relative w-full overflow-hidden rounded-xs bg-slate-900 shadow-2xl">
						<video
							src="<?php echo esc_url( get_template_directory_uri() . '/ui/nodal_15s_messy_desk_v1.mp4' ); ?>"
							class="block w-full h-full object-cover"
							autoplay
							loop
							muted
							playsinline
						></video>
					</div>
				</div>

				<!-- Right: 2/5 text -->
				<div class="lg:col-span-2 text-slate-100 space-y-6">
					<div class="space-y-2">
						<h2 class="text-3xl sm:text-4xl lg:text-5xl font-semibold tracking-tight">
							Nodal
						</h2>
						<p class="text-sm uppercase tracking-[0.22em] text-slate-300/80">
							A visual thinking tool for ideas, stories, and AI-assisted creativity
						</p>
					</div>

					<p class="text-slate-300 text-sm sm:text-base leading-relaxed">
						Nodal is a full-on product I designed and built from scratch out of boards, nodes, journeys, story mode,
						AI integration, templates, branding, and motion-driven UX. You can try it.
					</p>

					<div class="flex flex-wrap gap-2 pt-2">
						<span class="rounded-full border border-slate-500/40 bg-slate-500/10 px-3 py-1 text-xs uppercase tracking-wide text-slate-200">
							Product design
						</span>
						<span class="rounded-full border border-slate-500/40 bg-slate-500/10 px-3 py-1 text-xs uppercase tracking-wide text-slate-200">
							UX/UI
						</span>
						<span class="rounded-full border border-slate-500/40 bg-slate-500/10 px-3 py-1 text-xs uppercase tracking-wide text-slate-200">
							Front-end engineering
						</span>
						<span class="rounded-full border border-slate-500/40 bg-slate-500/10 px-3 py-1 text-xs uppercase tracking-wide text-slate-200">
							AI integration
						</span>
						<span class="rounded-full border border-slate-500/40 bg-slate-500/10 px-3 py-1 text-xs uppercase tracking-wide text-slate-200">
							Branding + motion design
						</span>
					</div>

					<div class="flex flex-wrap gap-4 pt-6">
						<a
							href="https://jacknycz.me/work/nodal/"
							class="inline-flex items-center justify-center rounded-xs border border-slate-400/70 px-5 py-2 text-sm font-medium text-slate-200 hover:bg-[#00cff5] visited:text-slate-200 hover:text-black transition-colors duration-200"
						>
							View Case Study
						</a>
						<a
							href="https://nodalapp.com"
							target="_blank"
							class="inline-flex items-center justify-center rounded-xs bg-slate-500 px-5 py-2 text-sm font-medium text-slate-950 visited:text-slate-950 hover:bg-slate-400 transition-colors duration-200"
						>
							Visit Nodal
						</a>
					</div>

				</div>
			</div>
		</section>