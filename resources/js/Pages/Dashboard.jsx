import {
  ArrowRightIcon,
  CalendarDaysIcon,
  CheckCircleIcon,
  ClipboardDocumentListIcon,
  ClockIcon,
  ExclamationTriangleIcon,
  PlusIcon,
} from '@heroicons/react/24/outline';
import { TASK_PRIORITY_CLASS_MAP, TASK_PRIORITY_TEXT_MAP, TASK_STATUS_CLASS_MAP, TASK_STATUS_TEXT_MAP } from '@/constants';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, usePage } from '@inertiajs/react';

function StatCard({ title, count, detail, Icon, iconClass, href }) {
  const content = (
    <>
      <div className="flex items-start justify-between gap-4">
        <div>
          <p className="text-sm font-medium text-slate-500 dark:text-slate-400">{title}</p>
          <p className="mt-3 text-3xl font-semibold tracking-tight text-slate-900 dark:text-white">{count}</p>
        </div>
        <span className={`rounded-xl p-3 ${iconClass}`}>
          <Icon className="h-6 w-6" />
        </span>
      </div>
      <p className="mt-4 text-sm text-slate-500 dark:text-slate-400">{detail}</p>
    </>
  );
  const className = 'block rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-slate-700 dark:bg-slate-800';

  return href ? (
    <Link href={href} className={className}>{content}</Link>
  ) : (
    <div className={className}>{content}</div>
  );
}

function formatDate(date) {
  if (!date) return 'No due date';

  const [year, month, day] = date.split('-').map(Number);
  return new Intl.DateTimeFormat(undefined, {
    month: 'short',
    day: 'numeric',
    year: 'numeric',
  }).format(new Date(year, month - 1, day));
}

export default function Dashboard({
  totalTasks = 0,
  pendingTasks = 0,
  inProgressTasks = 0,
  completedTasks = 0,
  overdueTasks = 0,
  dueSoonTasks = 0,
  activeTasks = [],
}) {
  const user = usePage().props.auth.user;
  const completionRate = totalTasks === 0 ? 0 : Math.round((completedTasks / totalTasks) * 100);

  return (
    <AuthenticatedLayout>
      <Head title="Dashboard" />

      <div className="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
        <section className="overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-700 via-indigo-600 to-violet-600 p-6 text-white shadow-lg sm:p-8">
          <div className="flex flex-col justify-between gap-8 md:flex-row md:items-center">
            <div className="max-w-2xl">
              <p className="text-sm font-medium text-indigo-100">Your workspace at a glance</p>
              <h1 className="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">
                Welcome back, {user.name}
              </h1>
              <p className="mt-3 text-indigo-100">
                Track your assigned work and keep your next deadlines in sight.
              </p>
              <div className="mt-6 flex flex-wrap gap-3">
                <Link
                  href={route('task.create')}
                  className="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-indigo-700 shadow-sm transition hover:bg-indigo-50"
                >
                  <PlusIcon className="h-5 w-5" />
                  Create a task
                </Link>
                <Link
                  href={route('task.myTasks')}
                  className="inline-flex items-center gap-2 rounded-xl border border-white/30 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10"
                >
                  View my tasks
                  <ArrowRightIcon className="h-4 w-4" />
                </Link>
              </div>
            </div>

            <div className="w-full rounded-2xl border border-white/20 bg-white/10 p-5 backdrop-blur md:max-w-xs">
              <div className="flex items-center justify-between text-sm">
                <span className="font-medium text-indigo-50">Overall completion</span>
                <span className="font-semibold">{completionRate}%</span>
              </div>
              <div
                className="mt-3 h-2.5 overflow-hidden rounded-full bg-indigo-950/30"
                role="progressbar"
                aria-label="Task completion"
                aria-valuenow={completionRate}
                aria-valuemin={0}
                aria-valuemax={100}
              >
                <div
                  className="h-full rounded-full bg-white transition-all"
                  style={{ width: `${completionRate}%` }}
                />
              </div>
              <p className="mt-3 text-sm text-indigo-100">
                {completedTasks} of {totalTasks} assigned tasks completed
              </p>
            </div>
          </div>
        </section>

        <section aria-label="Task summary" className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
          <StatCard
            title="Pending"
            count={pendingTasks}
            detail="Waiting to be started"
            Icon={ClipboardDocumentListIcon}
            iconClass="bg-amber-50 text-amber-600 dark:bg-amber-400/10 dark:text-amber-300"
            href={route('task.myTasks', { status: 'pending' })}
          />
          <StatCard
            title="In progress"
            count={inProgressTasks}
            detail="Currently being worked on"
            Icon={ClockIcon}
            iconClass="bg-blue-50 text-blue-600 dark:bg-blue-400/10 dark:text-blue-300"
            href={route('task.myTasks', { status: 'in_progress' })}
          />
          <StatCard
            title="Completed"
            count={completedTasks}
            detail="Successfully finished"
            Icon={CheckCircleIcon}
            iconClass="bg-emerald-50 text-emerald-600 dark:bg-emerald-400/10 dark:text-emerald-300"
            href={route('task.myTasks', { status: 'completed' })}
          />
          <StatCard
            title="Overdue"
            count={overdueTasks}
            detail="Active tasks past their due date"
            Icon={ExclamationTriangleIcon}
            iconClass="bg-rose-50 text-rose-600 dark:bg-rose-400/10 dark:text-rose-300"
          />
        </section>

        <section className="grid gap-6 lg:grid-cols-[minmax(0,1fr)_300px]">
          <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">
            <div className="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 dark:border-slate-700 sm:px-6">
              <div>
                <h2 className="text-lg font-semibold text-slate-900 dark:text-white">Up next</h2>
                <p className="mt-1 text-sm text-slate-500 dark:text-slate-400">
                  Your active tasks, ordered by due date
                </p>
                <div className="mt-3 flex flex-wrap gap-x-5 gap-y-2 text-xs text-slate-500 dark:text-slate-400" aria-label="Task priority guide">
                  <span><strong className="text-red-600 dark:text-red-400">High:</strong> Address first</span>
                  <span><strong className="text-amber-600 dark:text-amber-400">Medium:</strong> Plan soon</span>
                  <span><strong className="text-slate-600 dark:text-slate-300">Low:</strong> Can wait</span>
                </div>
              </div>
              <Link
                href={route('task.myTasks')}
                className="inline-flex items-center gap-1 text-sm font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-300"
              >
                View all
                <ArrowRightIcon className="h-4 w-4" />
              </Link>
            </div>

            {activeTasks.length > 0 ? (
              <div className="divide-y divide-slate-100 dark:divide-slate-700">
                {activeTasks.map((task) => (
                  <div key={task.id} className="flex flex-col gap-4 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div className="min-w-0">
                      <Link
                        href={route('task.show', task.id)}
                        className="block truncate font-medium text-slate-900 hover:text-indigo-600 dark:text-white dark:hover:text-indigo-300"
                      >
                        {task.name}
                      </Link>
                      <Link
                        href={route('project.show', task.project_id)}
                        className="mt-1 block truncate text-sm text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-300"
                      >
                        {task.project_name || 'Project'}
                      </Link>
                    </div>
                    <div className="flex flex-wrap items-center gap-2 sm:justify-end">
                      <span className={`rounded-full px-2.5 py-1 text-xs font-medium text-white ${TASK_STATUS_CLASS_MAP[task.status]}`}>
                        {TASK_STATUS_TEXT_MAP[task.status]}
                      </span>
                      <span className={`rounded-full px-2.5 py-1 text-xs font-medium text-white ${TASK_PRIORITY_CLASS_MAP[task.priority]}`}>
                        {TASK_PRIORITY_TEXT_MAP[task.priority]}
                      </span>
                      <span className={`inline-flex items-center gap-1.5 text-sm ${task.is_overdue ? 'font-medium text-rose-600 dark:text-rose-300' : 'text-slate-500 dark:text-slate-400'}`}>
                        <CalendarDaysIcon className="h-4 w-4" />
                        {task.is_overdue ? 'Overdue · ' : ''}{formatDate(task.due_date)}
                      </span>
                    </div>
                  </div>
                ))}
              </div>
            ) : (
              <div className="px-6 py-12 text-center">
                <CheckCircleIcon className="mx-auto h-10 w-10 text-emerald-500" />
                <h3 className="mt-3 font-semibold text-slate-900 dark:text-white">You’re all caught up</h3>
                <p className="mt-1 text-sm text-slate-500 dark:text-slate-400">
                  No pending or in-progress tasks are assigned to you.
                </p>
              </div>
            )}
          </div>

          <aside className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800 sm:p-6">
            <h2 className="text-lg font-semibold text-slate-900 dark:text-white">Deadline watch</h2>
            <p className="mt-1 text-sm text-slate-500 dark:text-slate-400">
              A quick look at what needs your attention.
            </p>
            <div className="mt-5 space-y-4">
              <div className="flex items-center justify-between rounded-xl bg-rose-50 p-4 dark:bg-rose-400/10">
                <div>
                  <p className="text-sm font-medium text-rose-800 dark:text-rose-200">Overdue</p>
                  <p className="mt-1 text-xs text-rose-700/80 dark:text-rose-200/70">Needs attention</p>
                </div>
                <span className="text-2xl font-semibold text-rose-700 dark:text-rose-200">{overdueTasks}</span>
              </div>
              <div className="flex items-center justify-between rounded-xl bg-indigo-50 p-4 dark:bg-indigo-400/10">
                <div>
                  <p className="text-sm font-medium text-indigo-800 dark:text-indigo-200">Due in 7 days</p>
                  <p className="mt-1 text-xs text-indigo-700/80 dark:text-indigo-200/70">Active tasks</p>
                </div>
                <span className="text-2xl font-semibold text-indigo-700 dark:text-indigo-200">{dueSoonTasks}</span>
              </div>
            </div>
            <p className="mt-5 border-t border-slate-100 pt-4 text-xs leading-5 text-slate-500 dark:border-slate-700 dark:text-slate-400">
              These numbers include only tasks assigned to you. Completed work is not counted as overdue.
            </p>
          </aside>
        </section>
      </div>
    </AuthenticatedLayout>
  );
}
