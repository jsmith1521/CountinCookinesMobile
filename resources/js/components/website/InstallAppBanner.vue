<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'
import { Button } from '@/components/ui/button'
import { Download, Share, X } from 'lucide-vue-next'

const showBanner = ref(false)
const isIOS = ref(false)
const statusMessage = ref('')
let deferredPrompt: any = null

const DISMISS_KEY = 'cc_pwa_banner_dismissed'

function isAppAlreadyInstalled(): boolean {
    const isStandalone = window.matchMedia('(display-mode: standalone)').matches
    const isIOSStandalone = (window.navigator as any).standalone === true
    return isStandalone || isIOSStandalone
}

function handleBeforeInstallPrompt(e: Event) {
    e.preventDefault()
    deferredPrompt = e

    if (!localStorage.getItem(DISMISS_KEY) && !isAppAlreadyInstalled()) {
        isIOS.value = false
        showBanner.value = true
    }
}

async function triggerInstall() {
    if (!deferredPrompt) {
        statusMessage.value =
            'In Chrome/Edge, you can also click the install icon in the address bar or menu to install.'
        return
    }

    deferredPrompt.prompt()
    const { outcome } = await deferredPrompt.userChoice

    if (outcome === 'accepted') {
        showBanner.value = false
    }
    deferredPrompt = null
}

function dismissBanner() {
    showBanner.value = false
    localStorage.setItem(DISMISS_KEY, 'true')
}

onMounted(() => {
    // Check if main.ts already caught the event before this component mounted
    if ((window as any).__deferredInstallPrompt) {
        deferredPrompt = (window as any).__deferredInstallPrompt
        if (!localStorage.getItem(DISMISS_KEY) && !isAppAlreadyInstalled()) {
            showBanner.value = true
        }
    }

    // Also keep listening in case it fires later
    window.addEventListener('beforeinstallprompt', handleBeforeInstallPrompt)
    const ua = window.navigator.userAgent
    const isiOSDevice = /iPad|iPhone|iPod/.test(ua) && !(window as any).MSStream
    const isSafari = /Safari/.test(ua) && !/CriOS|FxiOS|EdgiOS/.test(ua)

    if (isiOSDevice && isSafari) {
        isIOS.value = true
        showBanner.value = true
    }
})

onUnmounted(() => {
    window.removeEventListener('beforeinstallprompt', handleBeforeInstallPrompt)
})
</script>

<template>
    <div v-if="showBanner"
        class="mb-4 flex items-center justify-between gap-4 rounded-lg border bg-card p-3.5 text-card-foreground shadow-sm">
        <!-- Android / Chrome / Desktop View -->
        <div v-if="!isIOS" class="flex flex-1 flex-wrap items-center justify-between gap-3">
            <div class="text-sm">
                <p class="font-medium">Get one-tap access to Countin Cookies</p>
                <p class="text-muted-foreground text-xs">
                    Install the app on your device for faster check-ins—no app store needed.
                </p>
                <p v-if="statusMessage" class="text-amber-500 text-xs mt-1">
                    {{ statusMessage }}
                </p>
            </div>
            <Button size="sm" @click="triggerInstall" class="gap-1.5">
                <Download class="h-4 w-4" />
                Install App
            </Button>
        </div>

        <!-- iPhone / iPad Safari View -->
        <div v-else class="flex flex-1 items-center gap-3 text-sm">
            <div>
                <p class="font-medium">Add Countin Cookies to your Home Screen</p>
                <p class="text-muted-foreground text-xs flex flex-wrap items-center gap-1 mt-0.5">
                    Tap the
                    <Share class="inline h-3.5 w-3.5 text-primary" /> <strong>Share</strong> icon below and select
                    <strong>"Add to Home Screen"</strong> for instant access.
                </p>
            </div>
        </div>

        <!-- Dismiss Button -->
        <button @click="dismissBanner" aria-label="Dismiss install banner"
            class="text-muted-foreground hover:text-foreground rounded-md p-1 transition-colors">
            <X class="h-4 w-4" />
        </button>
    </div>
</template>