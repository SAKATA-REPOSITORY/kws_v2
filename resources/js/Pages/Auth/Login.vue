<script setup lang="ts">
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { CheckCircle2, X } from 'lucide-vue-next';
import { onMounted, ref, watch } from 'vue';

const props = defineProps<{
    canResetPassword?: boolean;
    status?: string;
}>();

const showStatusToast = ref(false);
let statusTimer: ReturnType<typeof setTimeout> | null = null;

function dismissToast() {
    if (statusTimer) {
        clearTimeout(statusTimer);
    }
    showStatusToast.value = false;
}

onMounted(() => {
    if (props.status) {
        showStatusToast.value = true;
        statusTimer = setTimeout(() => {
            showStatusToast.value = false;
        }, 5000);
    }
});

watch(
    () => props.status,
    (val) => {
        if (val) {
            showStatusToast.value = true;
            if (statusTimer) {
                clearTimeout(statusTimer);
            }
            statusTimer = setTimeout(() => {
                showStatusToast.value = false;
            }, 5000);
        }
    },
);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => {
            form.reset('password');
        },
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Masuk" />

        <Teleport to="body">
            <div
                class="pointer-events-none fixed inset-x-0 top-5 z-50 flex justify-center px-4 sm:top-7"
            >
                <Transition
                    enter-active-class="transform ease-out duration-300 transition"
                    enter-from-class="-translate-y-6 opacity-0 scale-95"
                    enter-to-class="translate-y-0 opacity-100 scale-100"
                    leave-active-class="transform ease-in duration-200 transition"
                    leave-from-class="translate-y-0 opacity-100 scale-100"
                    leave-to-class="-translate-y-5 opacity-0 scale-95"
                >
                    <div
                        v-if="showStatusToast && status"
                        class="pointer-events-auto flex w-full max-w-md items-start gap-3.5 rounded-2xl border border-emerald-500/30 bg-white/95 p-4 text-zinc-900 shadow-2xl backdrop-blur-md transition-all dark:border-emerald-500/40 dark:bg-zinc-900/95 dark:text-white sm:rounded-3xl"
                        role="alert"
                    >
                        <div
                            class="shadow-xs flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800 dark:bg-emerald-950/80 dark:text-emerald-300"
                        >
                            <CheckCircle2 class="h-5 w-5" />
                        </div>
                        <div class="min-w-0 flex-1 pt-0.5">
                            <p
                                class="text-xs font-black tracking-tight text-emerald-800 dark:text-emerald-300"
                            >
                                Status Sesi
                            </p>
                            <p
                                class="mt-1 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300"
                            >
                                {{ status }}
                            </p>
                        </div>
                        <button
                            type="button"
                            class="rounded-xl p-1 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                            aria-label="Tutup Notifikasi"
                            @click="dismissToast"
                        >
                            <X class="h-4 w-4" />
                        </button>
                    </div>
                </Transition>
            </div>
        </Teleport>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="password" value="Password" />

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="mt-4 block">
                <label class="flex items-center">
                    <Checkbox name="remember" v-model:checked="form.remember" />
                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400"
                        >Remember me</span
                    >
                </label>
            </div>

            <div class="mt-4 flex items-center justify-end">
                <Link
                    v-if="canResetPassword"
                    :href="route('password.request')"
                    class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:text-gray-400 dark:hover:text-gray-100 dark:focus:ring-offset-gray-800"
                >
                    Forgot your password?
                </Link>

                <PrimaryButton
                    class="ms-4"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Log in
                </PrimaryButton>
            </div>

            <div
                class="mt-6 border-t border-zinc-200 pt-4 text-center dark:border-zinc-700"
            >
                <Link
                    :href="route('superadmin.login')"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1B4D20] hover:underline dark:text-[#F5B800]"
                >
                    <span>Masuk ke Portal Superadmin / Pengurus &rarr;</span>
                </Link>
            </div>
        </form>
    </GuestLayout>
</template>
