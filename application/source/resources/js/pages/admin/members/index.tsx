import { Head, Link, router, useForm } from '@inertiajs/react';
import {
    CircleCheck,
    ChevronLeft,
    ChevronRight,
    Search,
    ShieldCheck,
    SlidersHorizontal,
    UserRoundX,
} from 'lucide-react';
import { useState } from 'react';
import type { FormEvent } from 'react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { dashboard } from '@/routes';
import {
    deleteRegistration,
    index as membersRoute,
    resendVerification,
    role as updateMemberRole,
    status as updateMemberStatus,
} from '@/routes/admin/members';

type MemberAccessStatus = 'pending' | 'active' | 'revoked';
type MemberState =
    | 'active'
    | 'pending-email-verification'
    | 'pending-admin-acceptance'
    | 'revoked';
type MemberRole = 'admin' | 'participant';

type Member = {
    id: number;
    name: string;
    email: string;
    role: string;
    is_active: boolean;
    access_status: MemberAccessStatus;
    email_verified_at: string | null;
    created_at: string | null;
};

type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

type MembersPage = {
    data: Member[];
    current_page: number;
    from: number | null;
    last_page: number;
    links: PaginationLink[];
    next_page_url: string | null;
    prev_page_url: string | null;
    to: number | null;
    total: number;
};

const accessStatusLabels: Record<MemberAccessStatus, string> = {
    pending: 'Pending',
    active: 'Active',
    revoked: 'Revoked',
};

const memberStateOptions: Array<{
    value: MemberState;
    label: string;
}> = [
    { value: 'active', label: 'Active Users' },
    {
        value: 'pending-email-verification',
        label: 'Pending Email Verification',
    },
    {
        value: 'pending-admin-acceptance',
        label: 'Pending Admin Acceptance',
    },
    { value: 'revoked', label: 'Revoked Access' },
];

const stateLabel = (state: MemberState): string =>
    memberStateOptions.find((option) => option.value === state)?.label ?? state;

const statusLabel = (status: MemberAccessStatus): string =>
    accessStatusLabels[status] ?? status;

const roleOptions: Array<{
    value: MemberRole;
    label: string;
}> = [
    { value: 'participant', label: 'Participant' },
    { value: 'admin', label: 'Administrator' },
];

const roleLabel = (role: string): string =>
    roleOptions.find((option) => option.value === role)?.label ?? role;

const isManageableRole = (role: string): role is MemberRole =>
    role === 'admin' || role === 'participant';

export default function AdminMembers({
    members,
    counts,
    filters,
    emailVerificationRequired,
}: {
    members: MembersPage;
    counts: Record<MemberState, number>;
    filters: {
        search: string;
        state: MemberState;
    };
    emailVerificationRequired: boolean;
}) {
    const [search, setSearch] = useState(filters.search);
    const [selectedRoleMember, setSelectedRoleMember] = useState<Member | null>(
        null,
    );
    const [selectedAccessMember, setSelectedAccessMember] =
        useState<Member | null>(null);
    const [revokingMemberId, setRevokingMemberId] = useState<number | null>(
        null,
    );
    const [registrationToDelete, setRegistrationToDelete] =
        useState<Member | null>(null);
    const [resendingMemberId, setResendingMemberId] = useState<number | null>(
        null,
    );
    const deleteForm = useForm<{ email: string; registration?: string }>({
        email: '',
    });
    const roleForm = useForm<{ role: MemberRole }>({
        role: 'participant',
    });

    const resendVerificationEmail = (member: Member) => {
        setResendingMemberId(member.id);
        router.post(
            resendVerification.url(member.id, { query: filters }),
            { email: member.email },
            {
                preserveScroll: true,
                onFinish: () => setResendingMemberId(null),
            },
        );
    };

    const confirmRegistrationDeletion = () => {
        if (registrationToDelete === null) {
            return;
        }

        deleteForm.delete(
            deleteRegistration.url(registrationToDelete.id, { query: filters }),
            {
                preserveScroll: true,
                onSuccess: () => setRegistrationToDelete(null),
            },
        );
    };

    const updateAccess = (member: Member, status: 'active' | 'revoked') => {
        router.patch(
            updateMemberStatus.url(member.id),
            { status },
            {
                preserveScroll: true,
            },
        );
    };

    const openAccessDialog = (member: Member) => {
        if (member.access_status !== 'active') {
            return;
        }

        setSelectedAccessMember(member);
    };

    const handleAccessDialogOpenChange = (open: boolean) => {
        if (!open && revokingMemberId !== null) {
            return;
        }

        if (!open) {
            setSelectedAccessMember(null);
        }
    };

    const confirmAccessRevocation = () => {
        if (selectedAccessMember === null) {
            return;
        }

        setRevokingMemberId(selectedAccessMember.id);
        router.patch(
            updateMemberStatus.url(selectedAccessMember.id),
            { status: 'revoked' },
            {
                preserveScroll: true,
                onSuccess: () => setSelectedAccessMember(null),
                onFinish: () => setRevokingMemberId(null),
            },
        );
    };

    const openRoleDialog = (member: Member) => {
        if (!isManageableRole(member.role)) {
            return;
        }

        setSelectedRoleMember(member);
        roleForm.setData('role', member.role);
        roleForm.clearErrors();
    };

    const handleRoleDialogOpenChange = (open: boolean) => {
        if (!open && roleForm.processing) {
            return;
        }

        if (!open) {
            setSelectedRoleMember(null);
            roleForm.resetAndClearErrors();
        }
    };

    const submitRoleChange = (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault();

        if (selectedRoleMember === null) {
            return;
        }

        roleForm.patch(updateMemberRole.url(selectedRoleMember.id), {
            preserveScroll: true,
            onSuccess: () => {
                setSelectedRoleMember(null);
                roleForm.resetAndClearErrors();
            },
        });
    };

    const changeState = (nextState: string) => {
        const params: Record<string, string> = {
            state: nextState,
        };

        if (search.trim() !== '') {
            params.search = search.trim();
        }

        router.get(membersRoute.url(), params, {
            preserveScroll: true,
            preserveState: true,
        });
    };

    const applyFilters = (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault();

        const params: Record<string, string> = {
            state: filters.state,
        };

        if (search.trim() !== '') {
            params.search = search.trim();
        }

        router.get(membersRoute.url(), params, {
            preserveScroll: true,
            preserveState: true,
        });
    };

    const clearSearch = () => {
        setSearch('');

        router.get(
            membersRoute.url(),
            { state: filters.state },
            {
                preserveScroll: true,
                preserveState: true,
            },
        );
    };

    const hasFilters = search.trim() !== '';
    const hasAppliedFilters = filters.search !== '';

    return (
        <>
            <Head title="Manage members" />
            <Dialog
                open={selectedRoleMember !== null}
                onOpenChange={handleRoleDialogOpenChange}
            >
                <DialogContent className="max-w-md">
                    <DialogHeader>
                        <DialogTitle>Change member role</DialogTitle>
                        <DialogDescription>
                            {selectedRoleMember
                                ? `Choose a role for ${selectedRoleMember.name}. This changes administrative permissions only.`
                                : null}
                        </DialogDescription>
                    </DialogHeader>
                    <form
                        className="flex flex-col gap-6"
                        onSubmit={submitRoleChange}
                    >
                        <div className="flex flex-col gap-2">
                            <Label htmlFor="member-role">Role</Label>
                            <Select
                                value={roleForm.data.role}
                                onValueChange={(value) =>
                                    roleForm.setData(
                                        'role',
                                        value as MemberRole,
                                    )
                                }
                                disabled={roleForm.processing}
                            >
                                <SelectTrigger
                                    id="member-role"
                                    className="w-full"
                                >
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    {roleOptions.map((option) => (
                                        <SelectItem
                                            key={option.value}
                                            value={option.value}
                                        >
                                            {option.label}
                                        </SelectItem>
                                    ))}
                                </SelectContent>
                            </Select>
                            {roleForm.errors.role ? (
                                <p className="text-sm text-destructive">
                                    {roleForm.errors.role}
                                </p>
                            ) : null}
                        </div>
                        <p className="text-sm text-muted-foreground">
                            Changing the role does not approve, restore, or
                            revoke access. Pending and revoked members remain
                            unable to enter the workspace.
                        </p>
                        <DialogFooter>
                            <DialogClose asChild>
                                <Button
                                    type="button"
                                    variant="outline"
                                    disabled={roleForm.processing}
                                >
                                    Cancel
                                </Button>
                            </DialogClose>
                            <Button
                                type="submit"
                                disabled={
                                    roleForm.processing ||
                                    selectedRoleMember === null ||
                                    roleForm.data.role ===
                                        selectedRoleMember?.role
                                }
                            >
                                {roleForm.processing
                                    ? 'Saving...'
                                    : 'Save role'}
                            </Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>
            <Dialog
                open={selectedAccessMember !== null}
                onOpenChange={handleAccessDialogOpenChange}
            >
                <DialogContent className="max-w-md">
                    <DialogHeader>
                        <DialogTitle>Revoke member access?</DialogTitle>
                        <DialogDescription>
                            {selectedAccessMember
                                ? `Revoking ${selectedAccessMember.name}'s access will prevent them from entering the workspace.`
                                : null}
                        </DialogDescription>
                    </DialogHeader>
                    {selectedAccessMember ? (
                        <div className="rounded-lg border bg-muted/30 p-4">
                            <p className="font-medium">
                                {selectedAccessMember.name}
                            </p>
                            <p className="text-sm text-muted-foreground">
                                {selectedAccessMember.email}
                            </p>
                        </div>
                    ) : null}
                    <DialogFooter>
                        <DialogClose asChild>
                            <Button
                                type="button"
                                variant="outline"
                                disabled={revokingMemberId !== null}
                            >
                                Keep access
                            </Button>
                        </DialogClose>
                        <Button
                            type="button"
                            onClick={confirmAccessRevocation}
                            disabled={
                                revokingMemberId !== null ||
                                selectedAccessMember === null
                            }
                        >
                            <UserRoundX data-icon="inline-start" />
                            {revokingMemberId !== null
                                ? 'Revoking...'
                                : 'Revoke access'}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
            <Dialog
                open={registrationToDelete !== null}
                onOpenChange={(open) => {
                    if (!open && !deleteForm.processing) {
                        setRegistrationToDelete(null);
                    }
                }}
            >
                <DialogContent className="max-w-md">
                    <DialogHeader>
                        <DialogTitle>Delete pending registration?</DialogTitle>
                        <DialogDescription>
                            This will delete the registration for{' '}
                            <strong>{registrationToDelete?.email}</strong>. The
                            participant can register again with the correct
                            email address.
                        </DialogDescription>
                    </DialogHeader>
                    {deleteForm.errors.registration ? (
                        <p role="alert" className="text-sm text-destructive">
                            {deleteForm.errors.registration}
                        </p>
                    ) : null}
                    <DialogFooter>
                        <DialogClose asChild>
                            <Button
                                type="button"
                                variant="outline"
                                disabled={deleteForm.processing}
                            >
                                Cancel
                            </Button>
                        </DialogClose>
                        <Button
                            type="button"
                            variant="destructive"
                            onClick={confirmRegistrationDeletion}
                            disabled={deleteForm.processing}
                        >
                            {deleteForm.processing
                                ? 'Deleting...'
                                : 'Delete registration'}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
            <div className="flex flex-1 flex-col gap-8 p-4 md:p-8">
                <div className="flex flex-col gap-2">
                    <Badge className="w-fit" variant="secondary">
                        Administration
                    </Badge>
                    <h1 className="text-3xl font-semibold tracking-tight">
                        Member access
                    </h1>
                    <p className="max-w-2xl text-muted-foreground">
                        Review registrations and manage access without changing
                        the content itself. Pending and revoked members cannot
                        enter the workspace.
                    </p>
                </div>

                <Card>
                    <CardHeader>
                        <div className="flex items-center justify-between gap-4">
                            <div className="flex flex-col gap-1.5">
                                <CardTitle>Lead Hub members</CardTitle>
                                <CardDescription>
                                    {members.total}{' '}
                                    {members.total === 1 ? 'member' : 'members'}
                                    {filters.search
                                        ? ` matching "${filters.search}"`
                                        : ` in ${stateLabel(filters.state).toLowerCase()}`}
                                </CardDescription>
                            </div>
                            <ShieldCheck className="size-5 text-muted-foreground" />
                        </div>
                    </CardHeader>
                    <CardContent className="flex flex-col gap-6">
                        <form
                            className="flex flex-col gap-4 rounded-xl border bg-card p-4 shadow-sm"
                            onSubmit={applyFilters}
                        >
                            <div className="flex items-center gap-2">
                                <SlidersHorizontal className="size-4 text-muted-foreground" />
                                <p className="text-sm font-medium">
                                    Filter members
                                </p>
                            </div>
                            <div className="flex flex-col gap-4">
                                <div className="flex flex-col gap-2">
                                    <Label htmlFor="member-search">
                                        Search
                                    </Label>
                                    <div className="relative">
                                        <Search className="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
                                        <Input
                                            id="member-search"
                                            className="pl-9"
                                            value={search}
                                            onChange={(event) =>
                                                setSearch(event.target.value)
                                            }
                                            placeholder="Name or email"
                                        />
                                    </div>
                                </div>
                            </div>
                            <div className="flex flex-wrap gap-2">
                                <Button type="submit">Apply filter</Button>
                                {hasFilters || hasAppliedFilters ? (
                                    <Button
                                        type="button"
                                        variant="outline"
                                        onClick={clearSearch}
                                    >
                                        Clear search
                                    </Button>
                                ) : null}
                            </div>
                        </form>

                        <Tabs
                            className="min-w-0"
                            value={filters.state}
                            onValueChange={changeState}
                        >
                            <TabsList className="grid !h-auto min-h-9 w-full min-w-0 grid-cols-1 gap-1 sm:grid-cols-2 xl:grid-cols-4">
                                {memberStateOptions.map((option) => (
                                    <TabsTrigger
                                        key={option.value}
                                        value={option.value}
                                        className="h-auto min-h-9 min-w-0 px-3 py-2 text-center leading-tight break-words whitespace-normal"
                                    >
                                        {option.label}
                                        {option.value ===
                                            'pending-email-verification' ||
                                        option.value ===
                                            'pending-admin-acceptance'
                                            ? ` (${counts[option.value]})`
                                            : null}
                                    </TabsTrigger>
                                ))}
                            </TabsList>

                            <TabsContent
                                value={filters.state}
                                className="mt-2 min-w-0"
                            >
                                {members.data.length === 0 ? (
                                    <div className="flex flex-col items-center gap-2 rounded-xl border border-dashed p-8 text-center">
                                        <p className="font-medium">
                                            {filters.search
                                                ? `No members matching "${filters.search}" found in ${stateLabel(filters.state).toLowerCase()}.`
                                                : `No members in ${stateLabel(filters.state).toLowerCase()}.`}
                                        </p>
                                        <p className="text-sm text-muted-foreground">
                                            {filters.search
                                                ? 'Try another name or email.'
                                                : 'Members will appear here when they enter this state.'}
                                        </p>
                                    </div>
                                ) : (
                                    <div className="flex flex-col gap-3">
                                        {members.data.map((member) => (
                                            <div
                                                key={member.id}
                                                className="flex min-w-0 flex-wrap items-center gap-4 rounded-lg border p-4"
                                            >
                                                <div className="flex min-w-0 flex-1 flex-col gap-1">
                                                    <p className="font-medium">
                                                        {member.name}
                                                    </p>
                                                    <p className="truncate text-sm text-muted-foreground">
                                                        {member.email}
                                                    </p>
                                                    <p className="text-xs text-muted-foreground">
                                                        {roleLabel(member.role)}{' '}
                                                        · joined{' '}
                                                        {member.created_at}
                                                    </p>
                                                    <p className="text-xs text-muted-foreground">
                                                        {member.email_verified_at
                                                            ? 'Email verified'
                                                            : 'Email not verified'}
                                                    </p>
                                                </div>
                                                <div className="flex w-full min-w-0 flex-wrap items-center gap-2 sm:w-auto sm:shrink-0">
                                                    {member.access_status !==
                                                    'active' ? (
                                                        <Badge
                                                            variant={
                                                                member.access_status ===
                                                                'revoked'
                                                                    ? 'destructive'
                                                                    : 'outline'
                                                            }
                                                        >
                                                            {statusLabel(
                                                                member.access_status,
                                                            )}
                                                        </Badge>
                                                    ) : null}
                                                    {member.access_status ===
                                                    'active' ? (
                                                        <span className="inline-flex items-center gap-1 text-sm font-medium text-emerald-700 dark:text-emerald-400">
                                                            <CircleCheck
                                                                aria-hidden="true"
                                                                className="size-4"
                                                            />
                                                            Active access
                                                        </span>
                                                    ) : null}
                                                    {member.access_status ===
                                                    'pending' ? (
                                                        !emailVerificationRequired ||
                                                        member.email_verified_at ? (
                                                            <Button
                                                                variant="default"
                                                                size="sm"
                                                                onClick={() =>
                                                                    updateAccess(
                                                                        member,
                                                                        'active',
                                                                    )
                                                                }
                                                            >
                                                                Approve access
                                                            </Button>
                                                        ) : (
                                                            <span className="text-xs text-muted-foreground">
                                                                Waiting for
                                                                email
                                                                verification
                                                            </span>
                                                        )
                                                    ) : (
                                                        <Button
                                                            variant="outline"
                                                            size="sm"
                                                            onClick={() =>
                                                                member.access_status ===
                                                                'active'
                                                                    ? openAccessDialog(
                                                                          member,
                                                                      )
                                                                    : updateAccess(
                                                                          member,
                                                                          'active',
                                                                      )
                                                            }
                                                        >
                                                            <UserRoundX data-icon="inline-start" />
                                                            {member.access_status ===
                                                            'active'
                                                                ? 'Revoke access'
                                                                : 'Restore access'}
                                                        </Button>
                                                    )}
                                                    {emailVerificationRequired &&
                                                    member.role ===
                                                        'participant' &&
                                                    member.access_status ===
                                                        'pending' &&
                                                    !member.email_verified_at ? (
                                                        <>
                                                            <Button
                                                                variant="outline"
                                                                size="sm"
                                                                disabled={
                                                                    resendingMemberId !==
                                                                    null
                                                                }
                                                                onClick={() =>
                                                                    resendVerificationEmail(
                                                                        member,
                                                                    )
                                                                }
                                                            >
                                                                {resendingMemberId ===
                                                                member.id
                                                                    ? 'Sending...'
                                                                    : 'Resend verification email'}
                                                            </Button>
                                                            <Button
                                                                variant="outline"
                                                                size="sm"
                                                                disabled={
                                                                    resendingMemberId !==
                                                                    null
                                                                }
                                                                onClick={() => {
                                                                    deleteForm.clearErrors();
                                                                    deleteForm.setData(
                                                                        'email',
                                                                        member.email,
                                                                    );
                                                                    setRegistrationToDelete(
                                                                        member,
                                                                    );
                                                                }}
                                                            >
                                                                Delete
                                                                registration
                                                            </Button>
                                                        </>
                                                    ) : null}
                                                    {isManageableRole(
                                                        member.role,
                                                    ) ? (
                                                        <Button
                                                            type="button"
                                                            variant="outline"
                                                            size="sm"
                                                            onClick={() =>
                                                                openRoleDialog(
                                                                    member,
                                                                )
                                                            }
                                                        >
                                                            Change role
                                                        </Button>
                                                    ) : null}
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                )}

                                {members.last_page > 1 ? (
                                    <nav
                                        className="flex flex-col gap-3 border-t pt-4 sm:flex-row sm:items-center sm:justify-between"
                                        aria-label="Member pagination"
                                    >
                                        <p className="text-sm text-muted-foreground">
                                            Showing {members.from} to{' '}
                                            {members.to} of {members.total}{' '}
                                            members
                                        </p>
                                        <div className="flex flex-wrap items-center gap-2">
                                            {members.prev_page_url ? (
                                                <Button
                                                    asChild
                                                    variant="outline"
                                                    size="sm"
                                                >
                                                    <Link
                                                        href={
                                                            members.prev_page_url
                                                        }
                                                        preserveScroll
                                                    >
                                                        <ChevronLeft data-icon="inline-start" />
                                                        Previous
                                                    </Link>
                                                </Button>
                                            ) : (
                                                <Button
                                                    type="button"
                                                    variant="outline"
                                                    size="sm"
                                                    disabled
                                                >
                                                    <ChevronLeft data-icon="inline-start" />
                                                    Previous
                                                </Button>
                                            )}
                                            <div className="flex flex-wrap items-center gap-1">
                                                {members.links
                                                    .filter(
                                                        ({ label }) =>
                                                            !label.includes(
                                                                'Previous',
                                                            ) &&
                                                            !label.includes(
                                                                'Next',
                                                            ),
                                                    )
                                                    .map((link, index) =>
                                                        link.url ? (
                                                            <Button
                                                                key={`${link.label}-${index}`}
                                                                asChild
                                                                variant={
                                                                    link.active
                                                                        ? 'default'
                                                                        : 'outline'
                                                                }
                                                                size="icon"
                                                            >
                                                                <Link
                                                                    href={
                                                                        link.url
                                                                    }
                                                                    preserveScroll
                                                                    aria-label={`Go to page ${link.label}`}
                                                                    aria-current={
                                                                        link.active
                                                                            ? 'page'
                                                                            : undefined
                                                                    }
                                                                >
                                                                    {link.label}
                                                                </Link>
                                                            </Button>
                                                        ) : (
                                                            <span
                                                                key={`${link.label}-${index}`}
                                                                className="flex size-9 items-center justify-center text-sm text-muted-foreground"
                                                                aria-hidden="true"
                                                            >
                                                                {link.label}
                                                            </span>
                                                        ),
                                                    )}
                                            </div>
                                            {members.next_page_url ? (
                                                <Button
                                                    asChild
                                                    variant="outline"
                                                    size="sm"
                                                >
                                                    <Link
                                                        href={
                                                            members.next_page_url
                                                        }
                                                        preserveScroll
                                                    >
                                                        Next
                                                        <ChevronRight data-icon="inline-end" />
                                                    </Link>
                                                </Button>
                                            ) : (
                                                <Button
                                                    type="button"
                                                    variant="outline"
                                                    size="sm"
                                                    disabled
                                                >
                                                    Next
                                                    <ChevronRight data-icon="inline-end" />
                                                </Button>
                                            )}
                                        </div>
                                    </nav>
                                ) : null}
                            </TabsContent>
                        </Tabs>
                    </CardContent>
                </Card>
            </div>
        </>
    );
}

AdminMembers.layout = {
    breadcrumbs: [
        {
            title: 'Home',
            href: dashboard(),
        },
        {
            title: 'Manage members',
            href: membersRoute(),
        },
    ],
};
