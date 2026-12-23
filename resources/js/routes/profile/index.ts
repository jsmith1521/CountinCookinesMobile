import {
    queryParams,
    type RouteQueryOptions,
    type RouteDefinition,
    type RouteFormDefinition,
} from './../../wayfinder'

/**
 * @see \App\Http\Controllers\ProfileController::store
 * @route '/settings'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ['post'],
    url: '/settings',
} satisfies RouteDefinition<['post']>

/**
 * @see \App\Http\Controllers\ProfileController::store
 * @route '/settings'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
 * @see \App\Http\Controllers\ProfileController::store
 * @route '/settings'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
 * @see \App\Http\Controllers\ProfileController::store
 * @route '/settings'
 */
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
 * @see \App\Http\Controllers\ProfileController::store
 * @route '/settings'
 */
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

const profile = {
    store: Object.assign(store, store),
}

export default profile
