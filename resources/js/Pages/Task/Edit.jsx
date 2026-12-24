import { Link, Head, useForm } from '@inertiajs/react'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout'
import React from 'react'
import InputLabel from '@/Components/InputLabel'
import TextInput from '@/Components/TextInput'
import InputError from '@/Components/InputError'
import TextAreaInput from '@/Components/TextAreaInput'
import SelectInput from '@/Components/SelectInput'
import { TASK_STATUS_RING_CLASS_MAP, TASK_PRIORITY_RING_CLASS_MAP } from '@/constants'
import ImageCropInput from '@/Components/ImageCropInput'

const Edit = ({ task, users, projects }) => {
  // console.log(users, projects);
  // console.log(task);
  const { data, setData, post, errors, reset } = useForm({
    project_id: task.project.id || '',
    assigned_user_id: task.assignedUser.id || '',
    image: null,
    image_crop: null,
    name: task.name || '',
    status: task.status || '',
    priority: task.priority || '',
    description: task.description || '',
    due_date: task.due_date || '',
    _method: 'PUT'
  })

  const onSubmit = (e) => {
    e.preventDefault();
    post(route('task.update', task.id), {
      preserveScroll: true,
    });
  }

  return (
    <AuthenticatedLayout
      header={
        <div className="flex justify-between items-center">
          <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            Edit Task "{task.name}"
          </h2>
          <Link href={route('task.create')} className="bg-emerald-500 py-2 px-3 text-white rounded shadow transition-all text-nowrap">
            Add new
          </Link>
        </div>
      }>

      <Head title="Edit Task" />

      <div className="pt-12 pb-3">
        <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
          <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
            <div className="p-6 text-gray-900 dark:text-gray-100">

              {/* task edit form */}
              <form
                onSubmit={onSubmit}
                className='p-4 sm:p-8 md:px-16 lg:px-32 bg-white dark:bg-gray-800 shadow sm:rounded-lg'>
                <div className='md:flex w-full md:gap-4'>
                  {/* Project  */}
                  <div className='w-full' >
                    <InputLabel
                      htmlFor="task_project_id"
                      value="Project"
                    />
                    <SelectInput
                      id="task_project_id"
                      name="project_id"
                      value={data.project_id}
                      className="mt-1 block w-full "
                      onChange={e => setData('project_id', e.target.value)}
                    >
                      <option value="">Select Project</option>
                      {projects.map(project => (
                        <option key={project.id} value={project.id}>{project.name}</option>
                      ))}

                    </SelectInput>
                    <InputError
                      message={errors.project_id}
                      className='mt-2 text-red-500'
                    />
                  </div>
                  {/* AssignedUser  */}
                  <div className='w-full' >
                    <InputLabel
                      htmlFor="task_assigned_user"
                      value="Assigned User"
                    />
                    <SelectInput
                      id="task_assigned_user"
                      name="assigned_user_id"
                      value={data.assigned_user_id}
                      className="mt-1 block w-full "
                      onChange={e => setData('assigned_user_id', e.target.value)}
                    >
                      <option value="">Select User</option>
                      {users.map(user => (
                        <option key={user.id} value={user.id}>{user.name}</option>
                      ))}

                    </SelectInput>
                    <InputError
                      message={errors.assigned_user_id}
                      className='mt-2 text-red-500'
                    />
                  </div>
                </div>
                <ImageCropInput
                  id="task_image_path"
                  label="Task Image"
                  image={data.image}
                  currentImage={task.image_banner_url}
                  onImageChange={(image) => setData('image', image)}
                  onCropChange={(crop) => setData('image_crop', crop)}
                  error={errors.image}
                  cropError={errors.image_crop}
                />
                {/* Task Name  */}
                <div className='mb-2'>
                  <InputLabel
                    htmlFor="task_name"
                    value="Task Name"
                  />
                  <TextInput
                    id="task_name"
                    type="text"
                    name="name"
                    value={data.name}
                    className="mt-1 block w-full"
                    isFocused={true}
                    onChange={e => setData('name', e.target.value)}
                  />
                  <InputError
                    message={errors.name}
                    className='mt-2 text-red-500'
                  />
                </div>
                {/* Task description  */}
                <div className='mb-2'>
                  <InputLabel
                    htmlFor="task_description"
                    value="Task Description"
                  />
                  <TextAreaInput
                    id="task_description"
                    name="description"
                    value={data.description}
                    rows="3"
                    className="mt-1 block w-full"
                    onChange={e => setData('description', e.target.value)}
                  />
                  <InputError
                    message={errors.description}
                    className='mt-2 text-red-500'
                  />
                </div>
                <div className='flex w-full gap-4'>
                  {/* Task status  */}
                  <div className='w-full' >
                    <InputLabel
                      htmlFor="task_status"
                      value="Task Status"
                    />
                    <SelectInput
                      id="task_status"
                      name="status"
                      value={data.status}
                      className={"mt-1 block w-full " + TASK_STATUS_RING_CLASS_MAP[data.status]}
                      onChange={e => setData('status', e.target.value)}
                    >
                      <option value="">Select Status</option>
                      <option value="pending">Pending</option>
                      <option value="in_progress">In Progress</option>
                      <option value="completed">Completed</option>
                    </SelectInput>
                    <InputError
                      message={errors.status}
                      className='mt-2 text-red-500'
                    />
                  </div>
                  {/* Task priority  */}
                  <div className='w-full' >
                    <InputLabel
                      htmlFor="task_priority"
                      value="Task Priority"
                    />
                    <SelectInput
                      id="task_priority"
                      name="priority"
                      value={data.priority}
                      className={"mt-1 block w-full " + TASK_PRIORITY_RING_CLASS_MAP[data.priority]}
                      onChange={e => setData('priority', e.target.value)}
                    >
                      <option value="">Select Priority</option>
                      <option value="low">Low</option>
                      <option value="medium">Medium</option>
                      <option value="high">High</option>
                    </SelectInput>
                    <InputError
                      message={errors.priority}
                      className='mt-2 text-red-500'
                    />
                  </div>
                  {/* Task due date  */}
                  <div className='w-full'>
                    <InputLabel
                      htmlFor="task_due_date"
                      value="Task Deadline"
                    />
                    <TextInput
                      id="task_due_date"
                      type="date"
                      name="due_date"
                      value={data.due_date}
                      className="mt-1 block w-full"
                      isFocused={true}
                      onChange={e => setData('due_date', e.target.value)}
                    />
                    <InputError
                      message={errors.due_date}
                      className='mt-2 text-red-500'
                    />
                  </div>
                </div>
                <div className='mt-4 text-right'>
                  <Link href={route('task.index')}
                    className='bg-gray-300 dark:bg-gray-100 py-1 px-3 text-gray-800 rounded shadow transition-all hover:bg-gray-200 mr-2'
                  >
                    Cancle
                  </Link>
                  <button className='bg-emerald-500 py-1 px-3 text-white rounded shadow transition-all hover:bg-emerald-600' type='submit'>
                    Submit
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>


    </AuthenticatedLayout >
  )
}

export default Edit
