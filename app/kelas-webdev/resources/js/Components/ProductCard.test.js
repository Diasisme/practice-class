import { describe, it, expect } from 'vitest'
import { mount } from '@vue/test-utils'
import ProductCard from './ProductCard.vue'

const product = {
  id: 1,
  product_name: 'Kopi Arabika',
  price: 25000,
  is_active: true,
}

describe('ProductCard', () => {
  it('menampilkan nama produk', () => {
    const wrapper = mount(ProductCard, { props: { product } })
    expect(wrapper.text()).toContain('Kopi Arabika')
  })

  it('menampilkan badge Nonaktif jika produk tidak aktif', () => {
    const wrapper = mount(ProductCard, {
      props: { product: { ...product, is_active: false } },
    })
    expect(wrapper.find('.badge').exists()).toBe(true)
  })

  it('memancarkan event delete dengan id produk', async () => {
    const wrapper = mount(ProductCard, { props: { product } })
    await wrapper.find('button').trigger('click')

    expect(wrapper.emitted('delete')).toHaveLength(1)
    expect(wrapper.emitted('delete')[0]).toEqual([1])
  })
})