import { watchEffect } from 'vue'

export interface SeoConfig {
    title: string
    description: string
    canonicalPath?: string
    ogImage?: string
    jsonLd?: Record<string, unknown>
}

function setMetaTag(attr: 'name' | 'property', key: string, content: string) {
    let el = document.querySelector(`meta[${attr}="${key}"]`) as HTMLMetaElement | null
    if (!el) {
        el = document.createElement('meta')
        el.setAttribute(attr, key)
        document.head.appendChild(el)
    }
    el.setAttribute('content', content)
}

function setCanonical(href: string) {
    let link = document.querySelector('link[rel="canonical"]') as HTMLLinkElement | null
    if (!link) {
        link = document.createElement('link')
        link.setAttribute('rel', 'canonical')
        document.head.appendChild(link)
    }
    link.setAttribute('href', href)
}

function setJsonLd(data?: Record<string, unknown>) {
    const id = 'countin-cookies-jsonld'
    const existing = document.getElementById(id)
    if (existing) existing.remove()
    if (!data) return

    const script = document.createElement('script')
    script.id = id
    script.type = 'application/ld+json'
    script.textContent = JSON.stringify(data)
    document.head.appendChild(script)
}

export function useSeo(config: SeoConfig) {
    watchEffect(() => {
        const origin = window.location.origin
        const canonicalUrl = config.canonicalPath
            ? `${origin}${config.canonicalPath}`
            : `${origin}${window.location.pathname}`

        document.title = config.title
        setMetaTag('name', 'description', config.description)

        // Open Graph (for sharing on social, text, Discord, etc.)
        setMetaTag('property', 'og:type', 'website')
        setMetaTag('property', 'og:title', config.title)
        setMetaTag('property', 'og:description', config.description)
        setMetaTag('property', 'og:url', canonicalUrl)
        if (config.ogImage) {
            setMetaTag('property', 'og:image', config.ogImage.startsWith('http') ? config.ogImage : `${origin}${config.ogImage}`)
        }

        // Twitter Card
        setMetaTag('name', 'twitter:card', 'summary_large_image')
        setMetaTag('name', 'twitter:title', config.title)
        setMetaTag('name', 'twitter:description', config.description)

        setCanonical(canonicalUrl)
        setJsonLd(config.jsonLd)
    })
}