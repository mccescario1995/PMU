<script setup lang="ts">
import { useAuth } from "~/composables/useAuth";
import { useRouter } from "#imports";
import { ref } from "vue";
import Loading from "~/components/Loading.vue";

definePageMeta({
  layout: "dashboard",
});

const { user } = useAuth();
const router = useRouter();

const saving = ref(false);

const form = reactive({
  orgName: "PMU Pasacao",
  address: "Pasacao, Camarines Sur",
  contact: "09391234567",
  email: "admin@pmu.gov.ph",
  unloadingFee: 50,
  facilityFee: 30,
  lowStockThreshold: 25,
});

async function save() {
  saving.value = true;
  try {
    // TODO: Replace with actual API call
    console.log(form);
    await new Promise((r) => setTimeout(r, 500)); // Simulate API call
  } finally {
    saving.value = false;
  }
}

function goToChangePassword() {
  router.push("/profile/change_password");
}

function goToForgotPassword() {
  const email = user.value?.email || "";
  router.push(
    `/forgot-password${email ? `?email=${encodeURIComponent(email)}` : ""}`,
  );
}
</script>

<template>
  <div class="p-6 max-w-2xl space-y-6">
    <div>
      <h1 class="text-2xl font-bold">Settings</h1>
      <p class="text-slate-500">Manage port profile and fee configuration.</p>
    </div>

    <div v-if="loading" class="flex items-center justify-center py-20">
      <Loading size="48" color="#3b82f6" />
    </div>

    <UForm v-else :state="form" @submit="save" class="space-y-4">
      <UCard>
        <template #header> Organization </template>
        <UFormField label="Organization Name">
          <UInput v-model="form.orgName" />
        </UFormField>
        <UFormField label="Address">
          <UInput v-model="form.address" />
        </UFormField>
        <UFormField label="Contact Number">
          <UInput v-model="form.contact" />
        </UFormField>
        <UFormField label="Email">
          <UInput type="email" v-model="form.email" />
        </UFormField>
      </UCard>

      <UCard>
        <template #header> Security </template>
        <UFormField label="Change Password" class="mb-3">
          <UButton
            variant="outline"
            color="primary"
            @click="goToChangePassword"
          >
            Change Password
          </UButton>
          <template #hint>
            <p class="text-xs text-slate-500">
              Update your account password (requires current password).
            </p>
          </template>
        </UFormField>
        <!-- <UFormField label="Forgot Password" class="mb-3">
          <UButton variant="outline" color="neutral" @click="goToForgotPassword">
            Request Reset Link
          </UButton>
          <template #hint>
            <p class="text-xs text-slate-500">Receive a password reset link via email.</p>
          </template>
        </UFormField> -->
      </UCard>

      <UButton type="submit" :loading="saving"> Save Changes </UButton>
    </UForm>
  </div>
</template>
