import { mount } from '@vue/test-utils'
import { describe, it, expect, vi } from 'vitest'
import FileUpload from '../src/components/FileUpload.vue'
import axios from 'axios'

vi.mock('axios')

const setFile = async (wrapper, file) => {
  const input = wrapper.find('[data-test="file-input"]')
  Object.defineProperty(input.element, 'files', {
    value: [file],
    writable: false,
  })
  await input.trigger('change')
}

describe('FileUpload.vue', () => {
  it('handles file upload input', async () => {
    const wrapper = mount(FileUpload)
    const file = new File(['hi'], 'test.pdf', { type: 'application/pdf' })
    await setFile(wrapper, file)
    expect(wrapper.find('[data-test="submit-btn"]').attributes('disabled')).toBeUndefined()
  })

  it('shows success on success API response', async () => {
    axios.post.mockResolvedValue({ status: 200 })
    const wrapper = mount(FileUpload)
    await setFile(wrapper, new File(['hi'], 'test.pdf'))
    await wrapper.find('[data-test="submit-btn"]').trigger('click')
    await wrapper.vm.$nextTick()
    expect(wrapper.find('[data-test="success-msg"]').exists()).toBe(true)
  })

  it('shows error on failed API response', async () => {
    axios.post.mockRejectedValue(new Error('fail'))
    const wrapper = mount(FileUpload)
    await setFile(wrapper, new File(['hi'], 'test.pdf'))
    await wrapper.find('[data-test="submit-btn"]').trigger('click')
    await wrapper.vm.$nextTick()
    expect(wrapper.find('[data-test="error-msg"]').exists()).toBe(true)
  })
})
