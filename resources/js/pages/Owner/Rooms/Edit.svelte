<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Kamar', href: '#' },
            { title: 'Ubah kamar', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { untrack } from 'svelte';
    import { Form, Link } from '@inertiajs/svelte';
    import Plus from '@lucide/svelte/icons/plus';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import AppHead from '@/components/AppHead.svelte';
    import Field from '@/components/Field.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';

    type Room = {
        id: number;
        property_id: number;
        room_type_id: number | null;
        code: string;
        operational_status: string;
        description: string | null;
        facilities: string[];
    };

    let {
        property,
        room,
        roomTypes,
    }: {
        property: { id: number; name: string };
        room: Room;
        roomTypes: { id: number; name: string }[];
    } = $props();

    let facilityFields = $state<string[]>(
        untrack(() =>
            room.facilities.length > 0 ? [...room.facilities] : [''],
        ),
    );

    function addFacility(): void {
        facilityFields = [...facilityFields, ''];
    }

    function removeFacility(index: number): void {
        facilityFields = facilityFields.filter(
            (_, itemIndex) => itemIndex !== index,
        );

        if (facilityFields.length === 0) {
            facilityFields = [''];
        }
    }
</script>

<AppHead title="Ubah kamar" />

<main class="page-container max-w-3xl">
    <PageHeader
        eyebrow={property.name}
        title={`Ubah kamar ${room.code}`}
        description="Perubahan fasilitas dan status operasional dicatat pada audit tenant."
    >
        <LinkButton href={`/owner/rooms/${room.id}`} variant="outline">
            Kembali
        </LinkButton>
    </PageHeader>

    <Form action={`/owner/rooms/${room.id}`} method="put" class="space-y-5">
        {#snippet children({ errors, processing })}
            <Panel title="Detail kamar">
                <div class="space-y-4">
                    <Field
                        label="Kode kamar"
                        htmlFor="code"
                        required
                        error={errors.code}
                    >
                        <Input
                            id="code"
                            name="code"
                            value={room.code}
                            required
                            maxlength={80}
                        />
                    </Field>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <Field
                            label="Tipe kamar"
                            htmlFor="room_type_id"
                            error={errors.room_type_id}
                        >
                            <select
                                id="room_type_id"
                                name="room_type_id"
                                value={room.room_type_id?.toString() ?? ''}
                            >
                                <option value="">Tanpa tipe</option>
                                {#each roomTypes as roomType (roomType.id)}
                                    <option value={roomType.id}
                                        >{roomType.name}</option
                                    >
                                {/each}
                            </select>
                        </Field>
                        <Field
                            label="Status operasional"
                            htmlFor="operational_status"
                            error={errors.operational_status}
                            hint="Mengubah ke tidak beroperasi ditolak bila ada booking atau masa sewa aktif."
                        >
                            <select
                                id="operational_status"
                                name="operational_status"
                                value={room.operational_status}
                            >
                                <option value="rentable"
                                    >Dapat disewakan</option
                                >
                                <option value="out_of_service"
                                    >Tidak beroperasi</option
                                >
                            </select>
                        </Field>
                    </div>
                    <Field
                        label="Keterangan"
                        htmlFor="description"
                        error={errors.description}
                    >
                        <textarea
                            id="description"
                            name="description"
                            rows={3}
                            maxlength="2000"
                            placeholder="Catatan tentang kamar"
                            >{room.description ?? ''}</textarea
                        >
                    </Field>
                </div>
            </Panel>

            <Panel title="Fasilitas">
                <div class="space-y-3">
                    {#each facilityFields as _, index (index)}
                        <div class="flex gap-2">
                            <Input
                                name="facilities[]"
                                bind:value={facilityFields[index]}
                                maxlength={100}
                                placeholder="Contoh: AC"
                            />
                            <Button
                                type="button"
                                variant="outline"
                                size="icon"
                                onclick={() => removeFacility(index)}
                                aria-label="Hapus fasilitas"
                            >
                                <Trash2 class="size-4" />
                            </Button>
                        </div>
                    {/each}
                    {#if errors.facilities}
                        <p class="text-xs font-medium text-destructive"
                            >{errors.facilities}</p
                        >
                    {/if}
                    {#if errors['facilities.0']}
                        <p class="text-xs font-medium text-destructive"
                            >{errors['facilities.0']}</p
                        >
                    {/if}
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        onclick={addFacility}
                    >
                        <Plus class="size-4" />
                        Tambah fasilitas
                    </Button>
                </div>
            </Panel>

            <div class="flex justify-end gap-2">
                <Link
                    href={`/owner/rooms/${room.id}`}
                    class="inline-flex h-10 items-center rounded-lg border bg-card px-4 text-sm font-semibold hover:bg-accent"
                    >Batal</Link
                >
                <Button type="submit" disabled={processing}>
                    {processing ? 'Menyimpan…' : 'Simpan perubahan'}
                </Button>
            </div>
        {/snippet}
    </Form>
</main>
