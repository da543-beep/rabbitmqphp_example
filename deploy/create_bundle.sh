#!/bin/bash
set -e

NAME=$1
DEVHOST=$2
DEVDIR=$3

LIST=bundleLists/$NAME.list

if [ -z "$NAME" ]; then
	echo "no bundle name provided"
	exit 1
fi
if [ -z "$DEVHOST" ]; then
	echo "enter the host machine name"
	exit 1
fi
if [ -z "$DEVDIR" ]; then
	echo "enter the directory on dev machine"
	exit 1
fi

if [ ! -f "$LIST" ]; then
	echo "no list exists for this bundle"
	exit 1
fi

if [[ ! "$NAME" =~ ^[A-Za-z0-9_-]+$ ]]; then
         echo "invalid bundle name"
         exit 1
fi

 if [[ ! "$VERSION" =~ ^[0-9]+$ ]]; then
         echo "invalid version"
         exit 1
fi
VERSION=$(mysql bundles -N -e "select coalesce(max(version), 0) + 1 from versions where bundle_name = '$NAME';")

echo "next version of $NAME is $VERSION"

FILE=$HOME/bundles/$NAME-$VERSION.tgz

ssh "$DEVHOST" "tar -czf - -C "$DEVDIR" --exclude='*.swp' --exclude='logs' --exclude='logging.ini' --exclude='database.ini' -T -" <"$LIST" > "$FILE"

echo "created file $FILE"

mysql bundles -e "INSERT INTO versions (bundle_name, version) VALUES ('$NAME', $VERSION);"

echo "recorded $NAME, v$VERSION as new"
