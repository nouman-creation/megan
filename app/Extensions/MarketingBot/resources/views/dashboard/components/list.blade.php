@php
	use App\Extensions\MarketingBot\System\Enums\CampaignStatus;
@endphp

<h3 class="col-span-2 self-center mb-2 pb-2 mt-5">
	@lang('Campaigns')
</h3>
<form action="" class="header-search relative group transition-all mb-5 w-full header-search-in-content">
	<div class="relative w-full max-lg:bg-white max-lg:p-3 max-lg:dark:bg-zinc-800">
		<svg stroke-width="1.5" class="lqd-header-search-icon pointer-events-none absolute start-3 top-1/2 z-10 w-5 -translate-y-1/2 opacity-75 max-lg:start-6" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
			<path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"></path>
			<path d="M21 21l-6 -6"></path>
		</svg>
		<div class="lqd-input-container relative peer">
			<input  class="lqd-input block peer w-full px-4 py-2 border border-input-border text-input-foreground text-base ring-offset-0 focus:border-secondary focus:outline-0 focus:ring focus:ring-secondary dark:focus:ring-foreground/10 sm:text-2xs lqd-input-md h-10 border-none bg-heading-foreground/5 transition-colors header-search-input ps-10 max-lg:rounded-md"  name="search" value="" type="text" placeholder="Search">
		</div>
	</div>
</form>

<div class="py-2">
	<x-table>
		<x-slot:head>
			<th>
				{{ __('ID') }}
			</th>
			<th>
				{{ __('Name') }}
			</th>
			<th>
				{{ __('Status') }}
			</th>
			<th>
				{{ __('Platform') }}
			</th>

			<th>
				{{ __('Schedule at') }}
			</th>

			<th class="text-end">
				{{ __('Action') }}
			</th>
		</x-slot:head>

		<x-slot:body>
			@foreach ($campaignList as $item)
				<tr>
					<td>
						{{ $item->id }}
					</td>
					<td>
						{{ $item->name }}
					</td>
					<td>
						<p @class([
								'lqd-posts-item-type sort-file inline-flex w-auto m-0 items-center gap-1.5 justify-self-start whitespace-nowrap rounded-full border px-2 py-1 text-[12px] font-medium leading-none',
								'text-green-500' => $item['status'] === CampaignStatus::published,
								'text-yellow-700' => $item['status'] === CampaignStatus::scheduled,
							])>
							@if ($item['status'] === CampaignStatus::published)
								<x-tabler-check class="size-4" />
							@elseif ($item['status'] ===  CampaignStatus::scheduled)
								<x-tabler-clock class="size-4" />
							@else
								<x-tabler-circle-dashed class="size-4" />
							@endif
							@lang(str()->title($item->status->value))
						</p>
					</td>
					<td>
						<img alt="{{ $item->type->name }}" src="{{ asset('vendor/marketing-bot/images/' . $item->type->value . '.png' ) }}" />
					</td>
					<td>
						{{ $item->scheduled_at ? $item->scheduled_at->format('Y-m-d H:i') : __('Not scheduled') }}
					</td>
					<td class="whitespace-nowrap text-end">
						@if ($app_is_demo)
							<x-button
								class="size-9"
								variant="ghost-shadow"
								hover-variant="danger"
								size="none"
								onclick="return toastr.info('This feature is disabled in Demo version.')"
								title="{{ __('Delete') }}"
							>
								<x-tabler-x class="size-4" />
							</x-button>
						@else
							<x-button
								href="{{ route('dashboard.user.marketing-bot.' . $item->type->value . '-campaign.edit', $item->id) }}"
								class="size-9"
								variant="ghost-shadow"
								size="none"
								title="{{ __('Delete') }}"
							>
								<x-tabler-edit class="size-4" />
							</x-button>
							<x-button
								data-delete="delete"
								data-delete-link="{{ route('dashboard.user.marketing-bot.' . $item->type->value . '-campaign.destroy', $item->id) }}"
								class="size-9"
								variant="ghost-shadow"
								hover-variant="danger"
								size="none"
								title="{{ __('Delete') }}"
							>
								<x-tabler-x class="size-4" />
							</x-button>

						@endif
					</td>
				</tr>
			@endforeach
		</x-slot:body>
	</x-table>

	<div class="mt-3 flex justify-end">
		{{ $campaignList->links() }}
	</div>
</div>
