<section
	class="flex flex-col -mt-16 mb-24 mx-auto space-y-6 w-full md:max-w-5xl items-center justify-center text-center text-slate-100"
	data-motion-section
	data-motion-stagger="0.22"
	data-motion-delay=".5"
>
	<div class="mx-auto mb-8 h-24 w-24 jn-signature [&>svg]:h-full [&>svg]:w-full" data-motion-item aria-hidden="true">
		<?php include get_template_directory() . '/ui/jn.svg'; ?>
	</div>

	<h3 class="text-2xl sm:text-3xl leading-relaxed font-light" data-motion-item>
		I'm Jack Nycz and I'm a product designer + front-end engineer focused on AI-powered, motion-driven interfaces
	</h3>
	<p class="text-sm font-light sm:text-base leading-relaxed" data-motion-item>
		AI said "digital designer" was boring and you guys keep changing all the job titles
	</p>
</section>

<style>
	.jn-signature {
		position: relative;
	}

	.jn-signature svg path {
		fill: #fff;
		opacity: 0;
		-webkit-mask-image: linear-gradient(120deg, transparent 0%, rgba(255, 255, 255, 0.8) 50%, transparent 100%);
		mask-image: linear-gradient(120deg, transparent 0%, rgba(255, 255, 255, 0.8) 50%, transparent 100%);
		-webkit-mask-size: 220% 220%;
		mask-size: 220% 220%;
		-webkit-mask-repeat: no-repeat;
		mask-repeat: no-repeat;
		-webkit-mask-position: -140% 0;
		mask-position: -140% 0;
		animation: jn-fill-sweep 1s ease-out forwards;
	}

	@keyframes jn-fill-sweep {
		0% {
			opacity: 0;
			-webkit-mask-position: -140% 0;
			mask-position: -140% 0;
		}
		15% {
			opacity: 1;
		}
		100% {
			opacity: 1;
			-webkit-mask-position: 100% 0;
			mask-position: 100% 0;
		}
	}
</style>

