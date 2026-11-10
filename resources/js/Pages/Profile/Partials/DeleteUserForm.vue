<script setup lang="ts">
import InputError from '@/Components/InputError.vue';
import Modal from '@/Components/Modal.vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { AlertTriangle, Lock, RefreshCw, Trash2, X } from 'lucide-vue-next';
import { computed, nextTick, ref } from 'vue';

const page = usePage();
const currentUser = computed(() => (page.props.auth as any)?.user || null);

const confirmingUserDeletion = ref(false);
const passwordInput = ref<HTMLInputElement | null>(null);

const form = useForm({
    password: '',
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;
    nextTick(() => passwordInput.value?.focus());
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value?.focus(),
        onFinish: () => {
            form.reset();
        },
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;
    form.clearErrors();
    form.reset();
};
</script>

<template>
    <section>
        <header class="border-b border-rose-100 pb-4 dark:border-rose-950/60">
            <div class="flex items-center gap-3">
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-2xl bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400"
                >
                    <AlertTriangle class="h-5 w-5" />
                </div>
                <div>
                    <h2
                        class="text-base font-black tracking-tight text-rose-700 dark:text-rose-400 sm:text-lg"
                    >
                        Zona Bahaya: Hapus Akun
                    </h2>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                        Tindakan permanen yang akan menghapus profil dan seluruh
                        data terkait dari sistem KWS.
                    </p>
                </div>
            </div>
        </header>

        <div class="mt-5 space-y-4">
            <div
                class="rounded-2xl border border-rose-200/80 bg-rose-50/60 p-4 text-xs leading-relaxed text-rose-900 dark:border-rose-950/60 dark:bg-rose-950/30 dark:text-rose-200"
            >
                <p>
                    <strong>Peringatan Penting:</strong> Setelah akun Anda
                    dihapus, semua sumber daya, hak akses otoritas, dan riwayat
                    yang terkait akan terhapus secara permanen dari server.
                    Tindakan ini tidak dapat dibatalkan.
                </p>
                <p
                    v-if="currentUser?.role === 'superadmin'"
                    class="mt-2 font-bold text-rose-700 dark:text-rose-300"
                >
                    Akun Anda saat ini memiliki peran Superadmin. Menghapus akun
                    ini akan mencabut hak akses tertinggi ke sistem portal KWS.
                </p>
            </div>

            <div>
                <button
                    type="button"
                    class="shadow-xs inline-flex items-center gap-2 rounded-xl bg-rose-600 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 dark:bg-rose-700 dark:hover:bg-rose-800"
                    @click="confirmUserDeletion"
                >
                    <Trash2 class="h-4 w-4" />
                    <span>Hapus Akun Pengguna</span>
                </button>
            </div>
        </div>

        <!-- Confirmation Modal -->
        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <div class="p-6 sm:p-7">
                <div
                    class="flex items-center justify-between border-b border-zinc-100 pb-4 dark:border-zinc-800"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-2xl bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400"
                        >
                            <Trash2 class="h-5 w-5" />
                        </div>
                        <div>
                            <h3
                                class="text-base font-black tracking-tight text-zinc-900 dark:text-white"
                            >
                                Konfirmasi Penghapusan Akun
                            </h3>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Harap verifikasi kata sandi Anda untuk
                                melanjutkan
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="rounded-xl p-1.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                        @click="closeModal"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <p
                    class="mt-4 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300"
                >
                    Apakah Anda yakin ingin menghapus akun ini secara permanen?
                    Seluruh data profil dan hak akses akan hilang. Masukkan kata
                    sandi akun untuk mengonfirmasi.
                </p>

                <div class="mt-4">
                    <label
                        for="delete_confirm_password"
                        class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                    >
                        Kata Sandi Akun
                    </label>
                    <div class="relative mt-1.5">
                        <Lock
                            class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                        />
                        <input
                            id="delete_confirm_password"
                            ref="passwordInput"
                            v-model="form.password"
                            type="password"
                            placeholder="Masukkan kata sandi untuk konfirmasi"
                            class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white py-2.5 pl-10 pr-4 text-xs font-medium text-zinc-900 transition focus:border-rose-500 focus:ring-1 focus:ring-rose-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            @keyup.enter="deleteUser"
                        />
                    </div>
                    <InputError
                        :message="form.errors.password"
                        class="mt-1.5 text-xs"
                    />
                </div>

                <div
                    class="mt-6 flex items-center justify-end gap-3 border-t border-zinc-100 pt-4 dark:border-zinc-800"
                >
                    <button
                        type="button"
                        class="rounded-xl border border-zinc-200 bg-white px-4 py-2 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                        @click="closeModal"
                    >
                        Batalkan
                    </button>

                    <button
                        type="button"
                        :disabled="form.processing"
                        class="shadow-xs inline-flex items-center gap-1.5 rounded-xl bg-rose-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-rose-700 disabled:opacity-50 dark:bg-rose-700 dark:hover:bg-rose-800"
                        @click="deleteUser"
                    >
                        <RefreshCw
                            v-if="form.processing"
                            class="h-3.5 w-3.5 animate-spin"
                        />
                        <span>Hapus Akun Permanen</span>
                    </button>
                </div>
            </div>
        </Modal>
    </section>
</template>
