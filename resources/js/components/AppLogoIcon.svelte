<script lang="ts">
    let {
        class: className = '',
        ...rest
    }: {
        class?: string;
        [key: string]: unknown;
    } = $props();
</script>

<svg
    xmlns="http://www.w3.org/2000/svg"
    viewBox="0 0 32 32"
    fill="none"
    class={className}
    aria-hidden="true"
    {...rest}
>
    <path
        d="M4.5 13.4 16 4l11.5 9.4V27a1.5 1.5 0 0 1-1.5 1.5h-6.6V19h-6.8v9.5H6A1.5 1.5 0 0 1 4.5 27V13.4Z"
        stroke="currentColor"
        stroke-width="2.4"
        stroke-linejoin="round"
    />
    <path
        d="M13.4 19h5.2"
        stroke="currentColor"
        stroke-width="2.4"
        stroke-linecap="round"
    />
</svg>
