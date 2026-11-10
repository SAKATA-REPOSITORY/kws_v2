<script setup lang="ts">
import InputError from '@/Components/InputError.vue';
import { useForm } from '@inertiajs/vue3';
import {
    CheckCircle2,
    Eye,
    EyeOff,
    KeyRound,
    Lock,
    RefreshCw,
} from 'lucide-vue-next';
import { ref } from 'vue';

const passwordInput = ref<HTMLInputElement | null>(null);
const currentPasswordInput = ref<HTMLInputElement | null>(null);

const showCurrentPassword = ref(false);
const showNewPassword = ref(false);
const showConfirmPassword = ref(false);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            showCurrentPassword.value = false;
            showNewPassword.value = false;
            showConfirmPassword.value = false;
        },
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value?.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value?.focus();
            }
        },
    });
};
</script>

<template>
    <section>
        <header class="border-b border-zinc-100 pb-4 dark:border-zinc-800">
            <div class="flex items-center gap-3">
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                >
                    <KeyRound class="h-5 w-5" />
                </div>
                <div>
                    <h2
                        class="text-base font-black tracking-tight text-zinc-900 dark:text-white sm:text-lg"
                    >
                        Pembaruan Kata Sandi
                    </h2>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                        Gunakan kombinasi sandi yang aman dan tidak mudah
                        ditebak untuk menjaga integritas data sistem.
                    </p>
                </div>
            </div>
        </header>

        <form @submit.prevent="updatePassword" class="mt-6 space-y-5">
            <!-- Kata Sandi Saat Ini -->
            <div>
                <label
                    for="current_password"
                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                >
                    Kata Sandi Saat Ini <span class="text-rose-500">*</span>
                </label>
                <div class="relative mt-1.5">
                    <Lock
                        class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                    />
                    <input
                        id="current_password"
                        ref="currentPasswordInput"
                        v-model="form.current_password"
                        :type="showCurrentPassword ? 'text' : 'password'"
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white py-2.5 pl-10 pr-10 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                    />
                    <button
                        type="button"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200"
                        @click="showCurrentPassword = !showCurrentPassword"
                        aria-label="Alihkan visibilitas sandi"
                    >
                        <EyeOff v-if="showCurrentPassword" class="h-4 w-4" />
                        <Eye v-else class="h-4 w-4" />
                    </button>
                </div>
                <InputError
                    :message="form.errors.current_password"
                    class="mt-1.5 text-xs"
                />
            </div>

            <!-- Kata Sandi Baru -->
            <div>
                <label
                    for="new_password"
                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                >
                    Kata Sandi Baru <span class="text-rose-500">*</span>
                </label>
                <div class="relative mt-1.5">
                    <KeyRound
                        class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                    />
                    <input
                        id="new_password"
                        ref="passwordInput"
                        v-model="form.password"
                        :type="showNewPassword ? 'text' : 'password'"
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white py-2.5 pl-10 pr-10 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                    />
                    <button
                        type="button"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200"
                        @click="showNewPassword = !showNewPassword"
                        aria-label="Alihkan visibilitas sandi"
                    >
                        <EyeOff v-if="showNewPassword" class="h-4 w-4" />
                        <Eye v-else class="h-4 w-4" />
                    </button>
                </div>
                <InputError
                    :message="form.errors.password"
                    class="mt-1.5 text-xs"
                />
            </div>

            <!-- Konfirmasi Kata Sandi Baru -->
            <div>
                <label
                    for="password_confirmation"
                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                >
                    Konfirmasi Kata Sandi Baru
                    <span class="text-rose-500">*</span>
                </label>
                <div class="relative mt-1.5">
                    <KeyRound
                        class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                    />
                    <input
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        :type="showConfirmPassword ? 'text' : 'password'"
                        autocomplete="new-password"
                        placeholder="Ulangi kata sandi baru"
                        class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white py-2.5 pl-10 pr-10 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                    />
                    <button
                        type="button"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200"
                        @click="showConfirmPassword = !showConfirmPassword"
                        aria-label="Alihkan visibilitas sandi"
                    >
                        <EyeOff v-if="showConfirmPassword" class="h-4 w-4" />
                        <Eye v-else class="h-4 w-4" />
                    </button>
                </div>
                <InputError
                    :message="form.errors.password_confirmation"
                    class="mt-1.5 text-xs"
                />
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
                    <span>Perbarui Kata Sandi</span>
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
                        <span>Kata sandi berhasil diperbarui.</span>
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>
