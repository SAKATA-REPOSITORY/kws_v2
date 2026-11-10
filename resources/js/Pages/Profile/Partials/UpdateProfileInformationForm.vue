<script setup lang="ts">
import InputError from '@/Components/InputError.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { CheckCircle2, Mail, RefreshCw, User } from 'lucide-vue-next';

defineProps<{
    mustVerifyEmail?: boolean;
    status?: string;
}>();

const user = usePage().props.auth.user as any;

const form = useForm({
    name: user.name,
    email: user.email,
});
</script>

<template>
    <section>
        <header class="border-b border-zinc-100 pb-4 dark:border-zinc-800">
            <div class="flex items-center gap-3">
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                >
                    <User class="h-5 w-5" />
                </div>
                <div>
                    <h2
                        class="text-base font-black tracking-tight text-zinc-900 dark:text-white sm:text-lg"
                    >
                        Informasi Profil & Kontak
                    </h2>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                        Perbarui nama lengkap dan alamat surel resmi yang
                        terdaftar pada sistem KWS.
                    </p>
                </div>
            </div>
        </header>

        <form
            @submit.prevent="form.patch(route('profile.update'))"
            class="mt-6 space-y-5"
        >
            <!-- Nama Lengkap -->
            <div>
                <label
                    for="profile_name"
                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                >
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <div class="relative mt-1.5">
                    <User
                        class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                    />
                    <input
                        id="profile_name"
                        v-model="form.name"
                        type="text"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Contoh: Raden Wiradadaha / Superadmin KWS"
                        class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white py-2.5 pl-10 pr-4 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                    />
                </div>
                <InputError
                    class="mt-1.5 text-xs"
                    :message="form.errors.name"
                />
            </div>

            <!-- Alamat Email -->
            <div>
                <label
                    for="profile_email"
                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                >
                    Alamat Email Resmi <span class="text-rose-500">*</span>
                </label>
                <div class="relative mt-1.5">
                    <Mail
                        class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                    />
                    <input
                        id="profile_email"
                        v-model="form.email"
                        type="email"
                        required
                        autocomplete="username"
                        placeholder="Contoh: admin@kws.id"
                        class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white py-2.5 pl-10 pr-4 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                    />
                </div>
                <InputError
                    class="mt-1.5 text-xs"
                    :message="form.errors.email"
                />
            </div>

            <!-- Email Verification Notice -->
            <div
                v-if="mustVerifyEmail && user.email_verified_at === null"
                class="rounded-2xl border border-amber-500/30 bg-amber-50/60 p-4 text-xs text-amber-900 dark:border-amber-500/40 dark:bg-amber-950/40 dark:text-amber-200"
            >
                <p>
                    Alamat email Anda saat ini belum terverifikasi secara resmi.
                    <Link
                        :href="route('verification.send')"
                        method="post"
                        as="button"
                        class="font-bold underline hover:text-amber-950 dark:hover:text-amber-100"
                    >
                        Klik di sini untuk mengirim ulang tautan verifikasi.
                    </Link>
                </p>

                <div
                    v-show="status === 'verification-link-sent'"
                    class="mt-2 flex items-center gap-1.5 font-bold text-emerald-700 dark:text-emerald-400"
                >
                    <CheckCircle2 class="h-4 w-4" />
                    <span
                        >Tautan verifikasi baru telah berhasil dikirim ke alamat
                        email Anda.</span
                    >
                </div>
            </div>

            <!-- Action Button & Feedback -->
            <div class="flex items-center gap-4 pt-2">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="shadow-xs inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#123616] disabled:opacity-50 dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#ffc720]"
                >
                    <RefreshCw
                        v-if="form.processing"
                        class="h-3.5 w-3.5 animate-spin"
                    />
                    <span>Simpan Perubahan</span>
                </button>

                <Transition
                    enter-active-class="transition duration-300 ease-out"
                    enter-from-class="opacity-0 translate-y-1"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition duration-200 ease-in"
                    leave-from-class="opacity-100 translate-y-0"
                    leave-to-class="opacity-0 translate-y-1"
                >
                    <p
                        v-if="form.recentlySuccessful"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 dark:text-emerald-400"
                    >
                        <CheckCircle2 class="h-4 w-4" />
                        <span>Data profil berhasil diperbarui.</span>
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>
